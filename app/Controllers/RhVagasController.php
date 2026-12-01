<?php

require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Middleware/RhAuth.php';


class RhVagasController
{
    private const CAMPOS_LISTA = [
        'responsabilidades',
        'requisitos',
        'diferenciais',
    ];

    /* ========================================
       LISTAGEM
    ======================================== */

    public function index(): void
    {
        RhAuth::requireLogin();

        $vagas = [];

        try {

            $pdo = Database::connect();

            $sql = "
                SELECT
                    v.id,
                    v.slug,
                    v.titulo,
                    v.setor,
                    v.tipo,
                    v.contrato,
                    v.localizacao,
                    v.status,
                    v.publicada_em,
                    v.encerrada_em,
                    v.criado_em,
                    v.atualizado_em,

                    (
                        SELECT COUNT(*)
                        FROM candidaturas c
                        WHERE c.vaga_id = v.slug
                    ) AS total_candidaturas

                FROM vagas v

                ORDER BY
                    CASE v.status
                        WHEN 'publicada' THEN 1
                        WHEN 'rascunho' THEN 2
                        WHEN 'encerrada' THEN 3
                        ELSE 4
                    END,
                    v.criado_em DESC
            ";

            $stmt = $pdo->query($sql);

            $vagas = $stmt->fetchAll();

        } catch (Throwable $e) {

            error_log(
                'Erro ao carregar vagas RH: '
                . $e->getMessage()
            );
        }


        $flashSuccess =
            $_SESSION['rh_flash_success']
            ?? '';

        $flashError =
            $_SESSION['rh_flash_error']
            ?? '';


        unset(
            $_SESSION['rh_flash_success'],
            $_SESSION['rh_flash_error']
        );


        $this->garantirCsrf();


        require __DIR__
            . '/../Views/rh/vagas.php';
    }


    /* ========================================
       NOVA VAGA
    ======================================== */

    public function create(): void
    {
        RhAuth::requireLogin();

        $this->garantirCsrf();


        $vaga = [

            'id' => 0,

            'titulo' => '',

            'setor' => '',

            'tipo' => 'Presencial',

            'contrato' => 'CLT',

            'localizacao' =>
                'Conceição da Feira - BA',

            'resumo' => '',

            'descricao' => '',

            'responsabilidades' => '',

            'requisitos' => '',

            'diferenciais' => '',

            'status' => 'rascunho',
        ];


        $modo = 'nova';


        $flashError =
            $_SESSION['rh_flash_error']
            ?? '';


        $old =
            $_SESSION['rh_vaga_old']
            ?? [];


        unset(
            $_SESSION['rh_flash_error'],
            $_SESSION['rh_vaga_old']
        );


        if (!empty($old)) {

            $vaga =
                array_merge(
                    $vaga,
                    $old
                );
        }


        require __DIR__
            . '/../Views/rh/vaga-form.php';
    }


    /* ========================================
       SALVAR NOVA VAGA
    ======================================== */

    public function store(): void
    {
        RhAuth::requireLogin();

        $this->validarCsrf();


        $dados =
            $this->obterDadosFormulario();


        $erros =
            $this->validarDados(
                $dados
            );


        if (!empty($erros)) {

            $_SESSION['rh_flash_error'] =
                implode(
                    ' ',
                    $erros
                );


            $_SESSION['rh_vaga_old'] =
                $dados;


            header(
                'Location: /Site_Avigro_MVC/public/index.php?route=rh/vaga/nova'
            );

            exit;
        }


        $acao =
            $_POST['acao']
            ?? 'rascunho';


        $status =
            $acao === 'publicar'
                ? 'publicada'
                : 'rascunho';


        try {

            $pdo =
                Database::connect();


            $slug =
                $this->gerarSlugUnico(
                    $pdo,
                    $dados['titulo']
                );


            $sql = "
                INSERT INTO vagas
                (
                    slug,
                    titulo,
                    setor,
                    tipo,
                    contrato,
                    localizacao,
                    resumo,
                    descricao,
                    responsabilidades,
                    requisitos,
                    diferenciais,
                    status,
                    criado_por,
                    publicada_em
                )
                VALUES
                (
                    :slug,
                    :titulo,
                    :setor,
                    :tipo,
                    :contrato,
                    :localizacao,
                    :resumo,
                    :descricao,
                    :responsabilidades,
                    :requisitos,
                    :diferenciais,
                    :status,
                    :criado_por,
                    :publicada_em
                )
            ";


            $stmt =
                $pdo->prepare(
                    $sql
                );


            $stmt->execute([

                ':slug' =>
                    $slug,

                ':titulo' =>
                    $dados['titulo'],

                ':setor' =>
                    $dados['setor'],

                ':tipo' =>
                    $dados['tipo'],

                ':contrato' =>
                    $dados['contrato'],

                ':localizacao' =>
                    $dados['localizacao'],

                ':resumo' =>
                    $dados['resumo'],

                ':descricao' =>
                    $dados['descricao'],

                ':responsabilidades' =>
                    trim($dados['responsabilidades']),

                ':requisitos' =>
                    trim($dados['requisitos']),

                ':diferenciais' =>
                    trim($dados['diferenciais']),

                ':status' =>
                    $status,

                ':criado_por' =>
                    RhAuth::userId(),

                ':publicada_em' =>
                    $status === 'publicada'
                        ? date('Y-m-d H:i:s')
                        : null,
            ]);


            $_SESSION['rh_flash_success'] =
                $status === 'publicada'
                    ? 'Vaga criada e publicada com sucesso.'
                    : 'Vaga salva como rascunho.';


        } catch (Throwable $e) {

            error_log(
                'Erro ao criar vaga RH: '
                . $e->getMessage()
            );


            $_SESSION['rh_flash_error'] =
                'Não foi possível salvar a vaga.';
        }


        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=rh/vagas'
        );

        exit;
    }


    /* ========================================
       EDITAR VAGA
    ======================================== */

    public function edit(): void
    {
        RhAuth::requireLogin();

        $this->garantirCsrf();


        $id =
            filter_input(
                INPUT_GET,
                'id',
                FILTER_VALIDATE_INT
            );


        if (!$id) {

            $this->redirectVagas(
                'Vaga não encontrada.'
            );
        }


        try {

            $pdo =
                Database::connect();


            $stmt =
                $pdo->prepare(
                    "
                    SELECT *
                    FROM vagas
                    WHERE id = :id
                    LIMIT 1
                    "
                );


            $stmt->execute([
                ':id' => $id
            ]);


            $vaga =
                $stmt->fetch();


        } catch (Throwable $e) {

            error_log(
                'Erro ao editar vaga RH: '
                . $e->getMessage()
            );


            $vaga = false;
        }


        if (!$vaga) {

            $this->redirectVagas(
                'Vaga não encontrada.'
            );
        }


        foreach (self::CAMPOS_LISTA as $campo) {
            $vaga[$campo] = $this->formatarListaParaEdicao($vaga[$campo]);
        }

        $modo = 'editar';


        $flashError =
            $_SESSION['rh_flash_error']
            ?? '';


        $old =
            $_SESSION['rh_vaga_old']
            ?? [];


        unset(
            $_SESSION['rh_flash_error'],
            $_SESSION['rh_vaga_old']
        );


        if (!empty($old)) {

            $vaga =
                array_merge(
                    $vaga,
                    $old
                );
        }


        require __DIR__
            . '/../Views/rh/vaga-form.php';
    }


    /* ========================================
       ATUALIZAR
    ======================================== */

    public function update(): void
    {
        RhAuth::requireLogin();

        $this->validarCsrf();


        $id =
            filter_input(
                INPUT_POST,
                'id',
                FILTER_VALIDATE_INT
            );


        if (!$id) {

            $this->redirectVagas(
                'Vaga inválida.'
            );
        }


        $dados =
            $this->obterDadosFormulario();


        $erros =
            $this->validarDados(
                $dados
            );


        if (!empty($erros)) {

            $_SESSION['rh_flash_error'] =
                implode(
                    ' ',
                    $erros
                );


            $_SESSION['rh_vaga_old'] =
                $dados;


            header(
                'Location: /Site_Avigro_MVC/public/index.php?route=rh/vaga/editar&id='
                . urlencode(
                    (string) $id
                )
            );

            exit;
        }


        $pdo = null;

        try {

            $pdo = Database::connect();
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'SELECT responsabilidades, requisitos, diferenciais
                 FROM vagas
                 WHERE id = :id
                 FOR UPDATE'
            );
            $stmt->execute([':id' => $id]);
            $listasSalvas = $stmt->fetch();

            if (!$listasSalvas) {
                throw new RuntimeException('Vaga não encontrada.');
            }

            foreach (self::CAMPOS_LISTA as $campo) {
                $dados[$campo] = $this->valorListaParaSalvar(
                    $listasSalvas[$campo],
                    $dados[$campo]
                );
            }

            $sql = "
                UPDATE vagas

                SET
                    titulo = :titulo,
                    setor = :setor,
                    tipo = :tipo,
                    contrato = :contrato,
                    localizacao = :localizacao,
                    resumo = :resumo,
                    descricao = :descricao,
                    responsabilidades = :responsabilidades,
                    requisitos = :requisitos,
                    diferenciais = :diferenciais

                WHERE id = :id
            ";


            $stmt =
                $pdo->prepare(
                    $sql
                );


            $stmt->execute([

                ':titulo' =>
                    $dados['titulo'],

                ':setor' =>
                    $dados['setor'],

                ':tipo' =>
                    $dados['tipo'],

                ':contrato' =>
                    $dados['contrato'],

                ':localizacao' =>
                    $dados['localizacao'],

                ':resumo' =>
                    $dados['resumo'],

                ':descricao' =>
                    $dados['descricao'],

                ':responsabilidades' =>
                    $dados['responsabilidades'],

                ':requisitos' =>
                    $dados['requisitos'],

                ':diferenciais' =>
                    $dados['diferenciais'],

                ':id' =>
                    $id,
            ]);


            $pdo->commit();

            $_SESSION['rh_flash_success'] =
                'Vaga atualizada com sucesso.';


        } catch (Throwable $e) {

            if ($pdo !== null && $pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log(
                'Erro ao atualizar vaga RH: '
                . $e->getMessage()
            );


            $_SESSION['rh_flash_error'] =
                'Não foi possível atualizar a vaga.';
        }


        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=rh/vagas'
        );

        exit;
    }


    /* ========================================
       ALTERAR STATUS
    ======================================== */

    public function status(): void
    {
        RhAuth::requireLogin();

        $this->validarCsrf();


        $id =
            filter_input(
                INPUT_POST,
                'id',
                FILTER_VALIDATE_INT
            );


        $novoStatus =
            $_POST['status']
            ?? '';


        $permitidos = [
            'rascunho',
            'publicada',
            'encerrada'
        ];


        if (
            !$id
            ||
            !in_array(
                $novoStatus,
                $permitidos,
                true
            )
        ) {

            $this->redirectVagas(
                'Operação inválida.'
            );
        }


        try {

            $pdo =
                Database::connect();


            if (
                $novoStatus
                === 'publicada'
            ) {

                $sql = "
                    UPDATE vagas

                    SET
                        status = 'publicada',

                        publicada_em =
                            COALESCE(
                                publicada_em,
                                NOW()
                            ),

                        encerrada_em = NULL

                    WHERE id = :id
                ";

            } elseif (
                $novoStatus
                === 'encerrada'
            ) {

                $sql = "
                    UPDATE vagas

                    SET
                        status = 'encerrada',
                        encerrada_em = NOW()

                    WHERE id = :id
                ";

            } else {

                $sql = "
                    UPDATE vagas

                    SET
                        status = 'rascunho',
                        encerrada_em = NULL

                    WHERE id = :id
                ";
            }


            $stmt =
                $pdo->prepare(
                    $sql
                );


            $stmt->execute([
                ':id' => $id
            ]);


            $mensagens = [

                'publicada' =>
                    'Vaga publicada com sucesso.',

                'encerrada' =>
                    'Vaga encerrada com sucesso.',

                'rascunho' =>
                    'Vaga movida para rascunho.',
            ];


            $_SESSION['rh_flash_success'] =
                $mensagens[
                    $novoStatus
                ];


        } catch (Throwable $e) {

            error_log(
                'Erro ao alterar status da vaga: '
                . $e->getMessage()
            );


            $_SESSION['rh_flash_error'] =
                'Não foi possível alterar o status da vaga.';
        }


        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=rh/vagas'
        );

        exit;
    }


    /* ========================================
       FORMULÁRIO
    ======================================== */

    private function obterDadosFormulario(): array
    {
        return [

            'titulo' =>
                trim(
                    $_POST['titulo']
                    ?? ''
                ),

            'setor' =>
                trim(
                    $_POST['setor']
                    ?? ''
                ),

            'tipo' =>
                trim(
                    $_POST['tipo']
                    ?? 'Presencial'
                ),

            'contrato' =>
                trim(
                    $_POST['contrato']
                    ?? 'CLT'
                ),

            'localizacao' =>
                trim(
                    $_POST['localizacao']
                    ?? ''
                ),

            'resumo' =>
                trim(
                    $_POST['resumo']
                    ?? ''
                ),

            'descricao' =>
                trim(
                    $_POST['descricao']
                    ?? ''
                ),

            'responsabilidades' =>
                (string) (
                    $_POST['responsabilidades']
                    ?? ''
                ),

            'requisitos' =>
                (string) (
                    $_POST['requisitos']
                    ?? ''
                ),

            'diferenciais' =>
                (string) (
                    $_POST['diferenciais']
                    ?? ''
                ),
        ];
    }


    private function formatarListaParaEdicao(?string $valor): string
    {
        $texto = $valor ?? '';
        $lista = json_decode($texto);

        if (is_array($lista) && array_filter($lista, 'is_string') === $lista) {
            return implode("\n", $lista);
        }

        return $texto;
    }

    private function valorListaParaSalvar(?string $salvo, string $enviado): ?string
    {
        $exibido = $this->formatarListaParaEdicao($salvo);
        $enviado = trim($enviado);
        $exibidoNormalizado = trim(str_replace("\r\n", "\n", $exibido));
        $enviadoNormalizado = str_replace("\r\n", "\n", $enviado);

        if ($exibidoNormalizado === $enviadoNormalizado) {
            return $salvo;
        }

        return $enviado;
    }

    /* ========================================
       VALIDAÇÃO
    ======================================== */

    private function validarDados(
        array $dados
    ): array {

        $erros = [];


        if (
            mb_strlen(
                $dados['titulo']
            ) < 3
        ) {

            $erros[] =
                'Informe o título da vaga.';
        }


        if (
            $dados['setor']
            === ''
        ) {

            $erros[] =
                'Informe o setor.';
        }


        if (
            $dados['localizacao']
            === ''
        ) {

            $erros[] =
                'Informe a localização.';
        }


        if (
            mb_strlen(
                $dados['descricao']
            ) < 10
        ) {

            $erros[] =
                'Informe uma descrição para a vaga.';
        }


        return $erros;
    }


    /* ========================================
       SLUG
    ======================================== */

    private function gerarSlugUnico(
        PDO $pdo,
        string $titulo
    ): string {

        $slug =
            trim(
                mb_strtolower(
                    $titulo
                )
            );


        $convertido =
            iconv(
                'UTF-8',
                'ASCII//TRANSLIT//IGNORE',
                $slug
            );


        if ($convertido !== false) {

            $slug = $convertido;
        }


        $slug =
            preg_replace(
                '/[^a-z0-9]+/',
                '-',
                $slug
            );


        $slug =
            trim(
                (string) $slug,
                '-'
            );


        if ($slug === '') {

            $slug = 'vaga';
        }


        $slugBase = $slug;

        $numero = 2;


        while (
            $this->slugExiste(
                $pdo,
                $slug
            )
        ) {

            $slug =
                $slugBase
                . '-'
                . $numero;

            $numero++;
        }


        return $slug;
    }


    private function slugExiste(
        PDO $pdo,
        string $slug
    ): bool {

        $stmt =
            $pdo->prepare(
                "
                SELECT id
                FROM vagas
                WHERE slug = :slug
                LIMIT 1
                "
            );


        $stmt->execute([
            ':slug' => $slug
        ]);


        return
            (bool) $stmt->fetchColumn();
    }


    /* ========================================
       CSRF
    ======================================== */

    private function garantirCsrf(): void
    {
        if (
            empty(
                $_SESSION[
                    'rh_csrf_token'
                ]
            )
        ) {

            $_SESSION[
                'rh_csrf_token'
            ] =
                bin2hex(
                    random_bytes(32)
                );
        }
    }


    private function validarCsrf(): void
    {
        $tokenSessao =
            $_SESSION[
                'rh_csrf_token'
            ]
            ?? '';


        $tokenFormulario =
            $_POST[
                'csrf_token'
            ]
            ?? '';


        if (
            $tokenSessao === ''
            ||
            $tokenFormulario === ''
            ||
            !hash_equals(
                $tokenSessao,
                $tokenFormulario
            )
        ) {

            http_response_code(403);

            exit(
                'Requisição inválida.'
            );
        }
    }


    /* ========================================
       REDIRECIONAMENTO
    ======================================== */

    private function redirectVagas(
        string $mensagem
    ): void {

        $_SESSION['rh_flash_error'] =
            $mensagem;


        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=rh/vagas'
        );


        exit;
    }
}
