<?php

require_once __DIR__ . '/../Core/AppUrl.php';
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/Curriculo.php';
require_once __DIR__ . '/../Middleware/RhAuth.php';


class RhCandidatosController
{
    /* ========================================
       LISTAGEM
    ======================================== */

    public function index(): void
    {
        RhAuth::requireLogin();


        $filtros = [

            'nome' =>
                trim(
                    $_GET['nome']
                    ?? ''
                ),

            'vaga' =>
                trim(
                    $_GET['vaga']
                    ?? ''
                ),

            'area' =>
                trim(
                    $_GET['area']
                    ?? ''
                ),

            'status' =>
                trim(
                    $_GET['status']
                    ?? ''
                ),

            'data_inicio' =>
                trim(
                    $_GET['data_inicio']
                    ?? ''
                ),

            'data_fim' =>
                trim(
                    $_GET['data_fim']
                    ?? ''
                ),
        ];


        $areas =
            $this->getAreas();


        $statusOpcoes =
            $this->getStatusOpcoes();


        $candidatos = [];
        $vagasFiltro = [];


        try {

            $pdo =
                Database::connect();


            /* ========================================
               VAGAS PARA FILTRO
            ======================================== */

            $stmt =
                $pdo->query(
                    "
                    SELECT DISTINCT
                        vaga_titulo
                    FROM candidaturas
                    WHERE vaga_titulo IS NOT NULL
                    AND vaga_titulo <> ''
                    ORDER BY vaga_titulo
                    "
                );


            $vagasFiltro =
                $stmt->fetchAll(
                    PDO::FETCH_COLUMN
                );


            /* ========================================
               LISTAGEM UNIFICADA
            ======================================== */

            $sql = "
                SELECT *
                FROM
                (
                    SELECT
                        c.id,
                        'vaga' AS origem,
                        c.nome,
                        c.email,
                        c.telefone,
                        c.cidade,

                        COALESCE(
                            NULLIF(TRIM(c.vaga_setor), ''),
                            v.setor,
                            ''
                        ) AS area,

                        c.vaga_titulo AS vaga,

                        c.status,
                        c.criado_em

                    FROM candidaturas c
                    LEFT JOIN vagas v ON v.slug = c.vaga_id


                    UNION ALL


                    SELECT
                        id,
                        'talento' AS origem,
                        nome,
                        email,
                        telefone,
                        cidade,

                        area_interesse AS area,

                        'Banco de Talentos' AS vaga,

                        status,
                        criado_em

                    FROM banco_talentos

                ) AS candidatos

                WHERE 1 = 1
            ";


            $params = [];


            /* ========================================
               NOME
            ======================================== */

            if (
                $filtros['nome']
                !== ''
            ) {

                $sql .= "
                    AND nome LIKE :nome
                ";


                $params[':nome'] =
                    '%'
                    . $filtros['nome']
                    . '%';
            }


            /* ========================================
               VAGA
            ======================================== */

            if (
                $filtros['vaga']
                !== ''
            ) {

                if (
                    $filtros['vaga']
                    === '__talentos__'
                ) {

                    $sql .= "
                        AND origem = 'talento'
                    ";

                } else {

                    $sql .= "
                        AND vaga = :vaga
                    ";


                    $params[':vaga'] =
                        $filtros['vaga'];
                }
            }


            /* ========================================
               ÁREA
            ======================================== */

            if (
                $filtros['area']
                !== ''
                &&
                isset(
                    $areas[
                        $filtros['area']
                    ]
                )
            ) {

                $sql .= "
                    AND
                    (
                        area = :area_codigo
                        OR
                        area = :area_nome
                    )
                ";


                $params[':area_codigo'] =
                    $filtros['area'];


                $params[':area_nome'] =
                    $areas[
                        $filtros['area']
                    ];
            }


            /* ========================================
               STATUS
            ======================================== */

            if (
                $filtros['status']
                !== ''
                &&
                isset(
                    $statusOpcoes[
                        $filtros['status']
                    ]
                )
            ) {

                $sql .= "
                    AND status = :status
                ";


                $params[':status'] =
                    $filtros['status'];
            }


            /* ========================================
               DATA INICIAL
            ======================================== */

            if (
                preg_match(
                    '/^\d{4}-\d{2}-\d{2}$/',
                    $filtros['data_inicio']
                )
            ) {

                $sql .= "
                    AND DATE(criado_em)
                    >= :data_inicio
                ";


                $params[':data_inicio'] =
                    $filtros['data_inicio'];
            }


            /* ========================================
               DATA FINAL
            ======================================== */

            if (
                preg_match(
                    '/^\d{4}-\d{2}-\d{2}$/',
                    $filtros['data_fim']
                )
            ) {

                $sql .= "
                    AND DATE(criado_em)
                    <= :data_fim
                ";


                $params[':data_fim'] =
                    $filtros['data_fim'];
            }


            $sql .= "
                ORDER BY criado_em DESC
                LIMIT 500
            ";


            $stmt =
                $pdo->prepare(
                    $sql
                );


            $stmt->execute(
                $params
            );


            $candidatos =
                $stmt->fetchAll();


        } catch (Throwable $e) {

            error_log('Erro lista candidatos RH.');
        }


        $flashError =
            $_SESSION['rh_flash_error']
            ?? '';


        unset(
            $_SESSION['rh_flash_error']
        );


        require __DIR__
            . '/../Views/rh/candidatos.php';
    }


    /* ========================================
   BANCO DE TALENTOS
======================================== */

public function bancoTalentos(): void
{
    RhAuth::requireLogin();


    $filtros = [

        'nome' =>
            trim(
                $_GET['nome']
                ?? ''
            ),

        'area' =>
            trim(
                $_GET['area']
                ?? ''
            ),

        'data_inicio' =>
            trim(
                $_GET['data_inicio']
                ?? ''
            ),

        'data_fim' =>
            trim(
                $_GET['data_fim']
                ?? ''
            ),
    ];


    $areas =
        $this->getAreas();


    $talentos = [];


    try {

        $pdo =
            Database::connect();


        $sql = "
            SELECT
                id,
                nome,
                email,
                telefone,
                cidade,
                area_interesse,
                status,
                criado_em
            FROM banco_talentos
            WHERE 1 = 1
        ";


        $params = [];


        /* ========================================
           NOME
        ======================================== */

        if (
            $filtros['nome']
            !== ''
        ) {

            $sql .= "
                AND nome LIKE :nome
            ";


            $params[':nome'] =
                '%'
                . $filtros['nome']
                . '%';
        }


        /* ========================================
           ÁREA
        ======================================== */

        if (
            $filtros['area']
            !== ''
            &&
            isset(
                $areas[
                    $filtros['area']
                ]
            )
        ) {

            $sql .= "
                AND
                (
                    area_interesse = :area_codigo
                    OR
                    area_interesse = :area_nome
                )
            ";


            $params[':area_codigo'] =
                $filtros['area'];


            $params[':area_nome'] =
                $areas[
                    $filtros['area']
                ];
        }


        /* ========================================
           DATA INICIAL
        ======================================== */

        if (
            preg_match(
                '/^\d{4}-\d{2}-\d{2}$/',
                $filtros['data_inicio']
            )
        ) {

            $sql .= "
                AND DATE(criado_em)
                >= :data_inicio
            ";


            $params[':data_inicio'] =
                $filtros['data_inicio'];
        }


        /* ========================================
           DATA FINAL
        ======================================== */

        if (
            preg_match(
                '/^\d{4}-\d{2}-\d{2}$/',
                $filtros['data_fim']
            )
        ) {

            $sql .= "
                AND DATE(criado_em)
                <= :data_fim
            ";


            $params[':data_fim'] =
                $filtros['data_fim'];
        }


        $sql .= "
            ORDER BY criado_em DESC
            LIMIT 500
        ";


        $stmt =
            $pdo->prepare(
                $sql
            );


        $stmt->execute(
            $params
        );


        $talentos =
            $stmt->fetchAll();


    } catch (Throwable $e) {

        error_log('Erro banco de talentos RH.');


        $_SESSION['rh_flash_error'] =
            'Não foi possível carregar o Banco de Talentos.';
    }


    $flashError =
        $_SESSION['rh_flash_error']
        ?? '';


    unset(
        $_SESSION['rh_flash_error']
    );


    require __DIR__
        . '/../Views/rh/banco-talentos.php';
}

    /* ========================================
       DETALHES
    ======================================== */

    public function show(): void
    {
        RhAuth::requireLogin();


        $id =
            filter_input(
                INPUT_GET,
                'id',
                FILTER_VALIDATE_INT
            );


        $origem =
            trim(
                $_GET['origem']
                ?? ''
            );


        if (
            !$id
            ||
            !in_array(
                $origem,
                [
                    'vaga',
                    'talento'
                ],
                true
            )
        ) {

            $this->redirectLista(
                'Candidato não encontrado.'
            );
        }


        try {

            $pdo =
                Database::connect();


            $candidato =
                $this->buscarCandidato(
                    $pdo,
                    (int) $id,
                    $origem
                );


        } catch (Throwable $e) {

            error_log('Erro detalhes candidato RH.');


            $this->redirectLista(
                'Não foi possível carregar os dados do candidato.'
            );
        }


        if (!$candidato) {

            $this->redirectLista(
                'Candidato não encontrado.'
            );
        }


        $areas =
            $this->getAreas();


        $statusOpcoes =
            $this->getStatusOpcoes();


        $csrfToken = $_SESSION['rh_csrf_token'] ?? null;
        if (!is_string($csrfToken) || $csrfToken === '') {
            $csrfToken = bin2hex(random_bytes(32));
            $_SESSION['rh_csrf_token'] = $csrfToken;
        }

        $flashError = $_SESSION['rh_flash_error'] ?? '';
        $flashSuccess = $_SESSION['rh_flash_candidato_success'] ?? '';
        unset($_SESSION['rh_flash_error'], $_SESSION['rh_flash_candidato_success']);


        require __DIR__
            . '/../Views/rh/candidato.php';
    }


    public function status(): void
    {
        RhAuth::requireLogin();

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            exit('Método não permitido.');
        }

        $tokenSessao = $_SESSION['rh_csrf_token'] ?? null;
        $tokenFormulario = $_POST['csrf_token'] ?? null;
        if (!is_string($tokenSessao) || $tokenSessao === '' || !is_string($tokenFormulario)
            || !hash_equals($tokenSessao, $tokenFormulario)
        ) {
            http_response_code(403);
            exit('Não foi possível validar a solicitação.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $origem = $_POST['origem'] ?? null;
        $tabela = match ($origem) {
            'vaga' => 'candidaturas',
            'talento' => 'banco_talentos',
            default => null,
        };
        if (!$id || $tabela === null) {
            $this->redirectLista('Candidato não encontrado.');
        }

        $status = $_POST['status'] ?? null;
        if (!is_string($status) || !isset($this->getStatusOpcoes()[$status])) {
            $this->redirectDetalhe($id, $origem, 'Selecione um status válido.');
        }

        $mensagem = 'Status atualizado com sucesso.';
        try {
            $pdo = Database::connect();
            $stmt = $pdo->prepare("UPDATE $tabela SET status = :status WHERE id = :id");
            $stmt->execute(['status' => $status, 'id' => $id]);

            // No MySQL, reenviar o mesmo status pode afetar zero linhas.
            if ($stmt->rowCount() === 0) {
                $consulta = $pdo->prepare("SELECT status FROM $tabela WHERE id = :id");
                $consulta->execute(['id' => $id]);
                $statusAtual = $consulta->fetchColumn();

                if ($statusAtual === false) {
                    $this->redirectLista('Candidato não encontrado.');
                }
                if ($statusAtual !== $status) {
                    $this->redirectDetalhe($id, $origem, 'O status mudou durante o envio. Confira o valor atual.');
                }

                $mensagem = 'O candidato já está com esse status.';
            }
        } catch (Throwable) {
            error_log('RH: falha ao atualizar status do candidato.');
            $this->redirectDetalhe($id, $origem, 'Não foi possível atualizar o status. Tente novamente.');
        }

        $this->redirectDetalhe($id, $origem, $mensagem, sucesso: true);
    }


    /* ========================================
       DOWNLOAD PROTEGIDO
    ======================================== */

    public function download(): void
    {
        RhAuth::requireLogin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $origem = $_GET['origem'] ?? '';
        $origem = is_string($origem) ? trim($origem) : '';
        if (!$id || !in_array($origem, ['vaga', 'talento'], true)) {
            $this->redirectLista('Currículo não encontrado.');
        }

        try {
            $candidato = $this->buscarCandidato(Database::connect(), $id, $origem);
        } catch (Throwable $e) {
            error_log('RH: falha ao consultar candidato para download.');
            $this->redirectLista('Não foi possível localizar o currículo.');
        }
        if (!$candidato) {
            $this->redirectLista('Candidato não encontrado.');
        }

        $arquivo = (string) ($candidato['curriculo_arquivo'] ?? '');
        if ($arquivo === '') {
            $this->redirectDetalhe($id, $origem, 'Este candidato não possui currículo disponível.');
        }
        $caminho = Curriculo::localizar($arquivo, $origem === 'vaga');
        if ($caminho === null) {
            $this->redirectDetalhe($id, $origem, 'O arquivo do currículo não foi encontrado no servidor.');
        }

        $extensao = strtolower(pathinfo($arquivo, PATHINFO_EXTENSION));
        try {
            $mime = Curriculo::mimeValidado($caminho, $extensao);
        } catch (Throwable $e) {
            error_log('RH: falha ao validar o tipo do currículo.');
            $this->redirectDetalhe($id, $origem, 'Não foi possível validar o currículo.');
        }
        if ($mime === null) {
            $this->redirectDetalhe($id, $origem, 'Não foi possível validar o currículo.');
        }

        $original = basename(str_replace('\\', '/', (string) ($candidato['curriculo_nome_original'] ?? '')));
        $nome = pathinfo($original, PATHINFO_FILENAME);
        $nome = trim(preg_replace('/[^\p{L}\p{M}\p{N} _()-]+/u', '_', $nome) ?? '', ' _-');
        if ($nome === '' || strlen($nome) > 160) {
            $nome = 'curriculo';
        }
        $nomeAscii = trim(preg_replace('/[^A-Za-z0-9_-]/', '_', $nome), '_') ?: 'curriculo';

        $leitura = @fopen($caminho, 'rb');
        if ($leitura === false) {
            $this->redirectDetalhe($id, $origem, 'O arquivo do currículo não foi encontrado no servidor.');
        }
        $info = fstat($leitura);

        while (ob_get_level() > 0 && @ob_end_clean()) {
        }

        header('Content-Type: ' . $mime);
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        if ($info !== false) {
            header('Content-Length: ' . $info['size']);
        }
        header('Content-Disposition: attachment; filename="' . $nomeAscii . '.' . $extensao
            . '"; filename*=UTF-8\'\'' . rawurlencode($nome . '.' . $extensao));

        @fpassthru($leitura);
        fclose($leitura);
        exit;
    }


    /* ========================================
       BUSCA CANDIDATO
    ======================================== */

    private function buscarCandidato(
        PDO $pdo,
        int $id,
        string $origem
    ): ?array {

        if ($origem === 'vaga') {

            $sql = "
                SELECT
                    c.id,

                    'vaga' AS origem,

                    c.nome,
                    c.email,
                    c.telefone,
                    c.cidade,

                    COALESCE(
                        NULLIF(TRIM(c.vaga_setor), ''),
                        v.setor,
                        ''
                    ) AS area,

                    c.vaga_titulo AS vaga,

                    c.mensagem,

                    c.curriculo_nome_original,
                    c.curriculo_arquivo,

                    c.consentimento_lgpd,
                    c.consentimento_em,

                    c.status,

                    c.criado_em

                FROM candidaturas c
                LEFT JOIN vagas v ON v.slug = c.vaga_id

                WHERE c.id = :id

                LIMIT 1
            ";

        } elseif ($origem === 'talento') {

            $sql = "
                SELECT
                    id,

                    'talento' AS origem,

                    nome,
                    email,
                    telefone,
                    cidade,

                    area_interesse AS area,

                    'Banco de Talentos' AS vaga,

                    mensagem,

                    curriculo_nome_original,
                    curriculo_arquivo,

                    consentimento_lgpd,
                    consentimento_em,

                    status,

                    criado_em

                FROM banco_talentos

                WHERE id = :id

                LIMIT 1
            ";

        } else {

            return null;
        }


        $stmt =
            $pdo->prepare(
                $sql
            );


        $stmt->execute([
            ':id' => $id
        ]);


        $resultado =
            $stmt->fetch();


        if (!$resultado) {

            return null;
        }


        return $resultado;
    }


    /* ========================================
       ÁREAS
    ======================================== */

    private function getAreas(): array
    {
        return [

            'administrativo' =>
                'Administrativo',

            'comercial' =>
                'Comercial',

            'financeiro' =>
                'Financeiro',

            'industrial' =>
                'Industrial',

            'logistica' =>
                'Logística',

            'manutencao' =>
                'Manutenção',

            'producao' =>
                'Produção',

            'producao-avicola' =>
                'Produção Avícola',

            'qualidade' =>
                'Qualidade',

            'rh' =>
                'Recursos Humanos',

            'tecnologia' =>
                'Tecnologia da Informação',

            'outros' =>
                'Outras áreas',
        ];
    }


    /* ========================================
       STATUS
    ======================================== */

    private function getStatusOpcoes(): array
    {
        return [

            'novo' =>
                'Novo',

            'em-analise' =>
                'Em análise',

            'entrevista' =>
                'Entrevista',

            'aprovado' =>
                'Aprovado',

            'nao-selecionado' =>
                'Não selecionado',

            'contratado' =>
                'Contratado',
        ];
    }


    /* ========================================
       REDIRECIONA PARA LISTAGEM
    ======================================== */

    private function redirectLista(
        string $mensagem
    ): void {

        $_SESSION['rh_flash_error'] =
            $mensagem;


        header(
            'Location: ' . AppUrl::path('/index.php?route=rh/candidatos')
        );


        exit;
    }


    /* ========================================
       REDIRECIONA PARA DETALHE
    ======================================== */

    private function redirectDetalhe(
        int $id,
        string $origem,
        string $mensagem,
        bool $sucesso = false
    ): void {

        $_SESSION[$sucesso ? 'rh_flash_candidato_success' : 'rh_flash_error'] =
            $mensagem;


        header(
            'Location: ' . AppUrl::path('/index.php?route=rh/candidato')
            . '&origem='
            . urlencode(
                $origem
            )
            . '&id='
            . urlencode(
                (string) $id
            )
        );


        exit;
    }
}