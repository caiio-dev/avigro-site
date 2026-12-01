<?php

require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Middleware/RhAuth.php';

class RhRelatoriosController
{
    private const AREA_CANDIDATURA = "COALESCE(NULLIF(TRIM(c.vaga_setor), ''), v.setor, '')";
    private const AREA_TALENTO = "COALESCE(TRIM(b.area_interesse), '')";
    private const ORIGEM_CANDIDATURAS = 'candidaturas c LEFT JOIN vagas v ON v.slug = c.vaga_id';

    // O RH aceita o código e o nome da área em registros de épocas diferentes.
    private const AREAS = [
        'administrativo' => 'Administrativo',
        'comercial' => 'Comercial',
        'financeiro' => 'Financeiro',
        'industrial' => 'Industrial',
        'logistica' => 'Logística',
        'manutencao' => 'Manutenção',
        'producao' => 'Produção',
        'producao-avicola' => 'Produção Avícola',
        'qualidade' => 'Qualidade',
        'rh' => 'Recursos Humanos',
        'tecnologia' => 'Tecnologia da Informação',
        'outros' => 'Outras áreas',
    ];

    public function index(): void
    {
        RhAuth::requireLogin();

        $filtros = ['inicio' => '', 'fim' => '', 'vaga' => '', 'area' => ''];
        $vagas = $areas = $indicadores = $porVaga = $porArea = [];
        $emissao = null;
        $erro = null;

        try {
            $pdo = Database::connect();
            $vagas = $this->listarVagas($pdo);
            $areas = $this->listarAreas($pdo);
            $filtros = $this->validarFiltros($_GET, $vagas, $areas);

            $status = $this->consultar($pdo, "
                SELECT CURRENT_TIMESTAMP AS emitido_em,
                    COUNT(CASE WHEN status = 'publicada' THEN 1 END) AS publicadas,
                    COUNT(CASE WHEN status = 'encerrada' THEN 1 END) AS encerradas,
                    COUNT(CASE WHEN status = 'rascunho' THEN 1 END) AS rascunhos
                FROM vagas
            ")[0];
            $emissao = new DateTimeImmutable($status['emitido_em']);

            $areaCandidatura = self::AREA_CANDIDATURA;
            $areaTalento = self::AREA_TALENTO;
            $origem = self::ORIGEM_CANDIDATURAS;
            $valoresArea = $areas[$filtros['area']]['valores'] ?? [];
            $vaga = $filtros['vaga'] === '' ? [] : ['c.vaga_id = ?' => [$filtros['vaga']]];
            $candidatura = $vaga + $this->condicaoArea("TRIM($areaCandidatura)", $valoresArea);
            $talento = $this->condicaoArea($areaTalento, $valoresArea);

            $candidaturas = $this->consultar($pdo, "
                SELECT c.vaga_id, TRIM($areaCandidatura) AS area, COUNT(*) AS total
                FROM $origem
                WHERE 1 = 1
            ", $this->condicoesPeriodo($filtros, 'c.criado_em') + $candidatura, 'GROUP BY c.vaga_id, area');
            $talentos = $this->consultar($pdo, "
                SELECT $areaTalento AS area, COUNT(*) AS total
                FROM banco_talentos b
                WHERE 1 = 1
            ", $this->condicoesPeriodo($filtros, 'b.criado_em') + $talento, 'GROUP BY area');

            $hoje = $emissao->setTime(0, 0);
            $mes = $hoje->modify('first day of this month');
            $janelas = $this->consultar($pdo, "
                SELECT COUNT(CASE WHEN c.criado_em >= ? AND c.criado_em < ? THEN 1 END) AS hoje,
                    COUNT(*) AS mes
                FROM $origem
                WHERE c.criado_em >= ? AND c.criado_em < ?
            ", $candidatura, '', [
                $hoje->format('Y-m-d'), $hoje->modify('+1 day')->format('Y-m-d'),
                $mes->format('Y-m-d'), $mes->modify('+1 month')->format('Y-m-d'),
            ])[0];

            $indicadores = [
                'candidaturas' => array_sum(array_column($candidaturas, 'total')),
                'talentos' => array_sum(array_column($talentos, 'total')),
                'hoje' => (int) $janelas['hoje'],
                'mes' => (int) $janelas['mes'],
                'publicadas' => (int) $status['publicadas'],
                'encerradas' => (int) $status['encerradas'],
                'rascunhos' => (int) $status['rascunhos'],
            ];

            foreach ($candidaturas as $linha) {
                $slug = $linha['vaga_id'];
                $porVaga[$slug] = ($porVaga[$slug] ?? 0) + (int) $linha['total'];
            }
            arsort($porVaga, SORT_NUMERIC);

            foreach (['candidaturas' => $candidaturas, 'talentos' => $talentos] as $fonte => $linhas) {
                foreach ($linhas as $linha) {
                    [$chave, $nome] = $this->identificarArea($linha['area']);
                    $porArea[$chave] ??= [
                        'nome' => $areas[$chave]['nome'] ?? $nome,
                        'candidaturas' => 0,
                        'talentos' => 0,
                        'total' => 0,
                    ];
                    $porArea[$chave][$fonte] += (int) $linha['total'];
                    $porArea[$chave]['total'] += (int) $linha['total'];
                }
            }
            usort($porArea, static fn ($a, $b) => ($b['total'] <=> $a['total']) ?: strnatcasecmp($a['nome'], $b['nome']));
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            $erro = $e->getMessage();
        } catch (Throwable $e) {
            http_response_code(500);
            error_log('Erro ao gerar relatórios RH: ' . $e->getMessage());
            $erro = 'Não foi possível carregar o relatório. Tente novamente.';
        }

        require __DIR__ . '/../Views/rh/relatorios.php';
    }

    private function listarVagas(PDO $pdo): array
    {
        $linhas = $this->consultar($pdo, "
            SELECT slugs.vaga_id,
                COALESCE(v.titulo, historico.titulo, NULLIF(slugs.vaga_id, ''), 'Vaga sem identificação') AS titulo
            FROM (
                SELECT slug AS vaga_id FROM vagas
                UNION
                SELECT vaga_id FROM candidaturas
            ) AS slugs
            LEFT JOIN vagas v ON v.slug = slugs.vaga_id
            LEFT JOIN (
                SELECT vaga_id, MAX(NULLIF(TRIM(vaga_titulo), '')) AS titulo
                FROM candidaturas
                GROUP BY vaga_id
            ) AS historico ON historico.vaga_id = slugs.vaga_id
            ORDER BY titulo, slugs.vaga_id
        ");

        return array_column($linhas, 'titulo', 'vaga_id');
    }

    private function listarAreas(PDO $pdo): array
    {
        $areaCandidatura = self::AREA_CANDIDATURA;
        $areaTalento = self::AREA_TALENTO;
        $origem = self::ORIGEM_CANDIDATURAS;
        $linhas = $this->consultar($pdo, "
            SELECT DISTINCT TRIM($areaCandidatura) AS area FROM $origem
            UNION
            SELECT DISTINCT $areaTalento AS area FROM banco_talentos b
            UNION
            SELECT DISTINCT TRIM(setor) AS area FROM vagas
        ");

        $areas = ['sem-area' => ['nome' => 'Sem área', 'valores' => ['']]];
        foreach ($linhas as $linha) {
            [$chave, $nome] = $this->identificarArea($linha['area']);
            $areas[$chave] ??= ['nome' => $nome, 'valores' => []];
            $areas[$chave]['valores'][] = $linha['area'];
        }

        uasort($areas, static fn ($a, $b) => strnatcasecmp($a['nome'], $b['nome']));
        return $areas;
    }

    private function identificarArea(string $area): array
    {
        if ($area === '') {
            return ['sem-area', 'Sem área'];
        }

        $nome = self::AREAS[mb_strtolower($area, 'UTF-8')] ?? $area;
        $chave = mb_strtolower($nome, 'UTF-8');
        foreach (self::AREAS as $rotulo) {
            if (mb_strtolower($rotulo, 'UTF-8') === $chave) {
                return ['area:' . $chave, $rotulo];
            }
        }

        return ['area:' . $chave, $nome];
    }

    private function validarFiltros(array $entrada, array $vagas, array $areas): array
    {
        $filtros = [];
        foreach (['inicio', 'fim', 'vaga', 'area'] as $campo) {
            $valor = $entrada[$campo] ?? '';
            if (!is_string($valor)) {
                throw new InvalidArgumentException('Informe um valor válido para cada filtro.');
            }
            $filtros[$campo] = trim($valor);
        }

        foreach (['inicio', 'fim'] as $campo) {
            $valor = $filtros[$campo];
            if ($valor !== '') {
                $data = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $valor)
                    ? DateTimeImmutable::createFromFormat('!Y-m-d', $valor)
                    : false;
                if (!$data || $data->format('Y-m-d') !== $valor || $valor < '1000-01-01' || $valor > '9999-12-30') {
                    throw new InvalidArgumentException('Informe datas válidas para o período.');
                }
            }
        }

        if ($filtros['inicio'] !== '' && $filtros['fim'] !== '' && $filtros['inicio'] > $filtros['fim']) {
            throw new InvalidArgumentException('A data inicial deve ser anterior ou igual à data final.');
        }
        if ($filtros['vaga'] !== '' && !isset($vagas[$filtros['vaga']])) {
            throw new InvalidArgumentException('Selecione uma vaga disponível no filtro.');
        }
        if ($filtros['area'] !== '' && !isset($areas[$filtros['area']])) {
            throw new InvalidArgumentException('Selecione uma área disponível no filtro.');
        }

        return $filtros;
    }

    private function condicoesPeriodo(array $filtros, string $coluna): array
    {
        $condicoes = [];
        if ($filtros['inicio'] !== '') {
            $condicoes["$coluna >= ?"] = [$filtros['inicio']];
        }
        if ($filtros['fim'] !== '') {
            $condicoes["$coluna < ?"] = [(new DateTimeImmutable($filtros['fim']))->modify('+1 day')->format('Y-m-d')];
        }

        return $condicoes;
    }

    private function condicaoArea(string $expressao, array $valores): array
    {
        if (!$valores) {
            return [];
        }

        $marcadores = implode(', ', array_fill(0, count($valores), '?'));
        return ["$expressao IN ($marcadores)" => $valores];
    }

    private function consultar(PDO $pdo, string $sql, array $condicoes = [], string $final = '', array $params = []): array
    {
        foreach ($condicoes as $condicao => $valores) {
            $sql .= ' AND ' . $condicao;
            array_push($params, ...$valores);
        }

        $stmt = $pdo->prepare($sql . ' ' . $final);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
