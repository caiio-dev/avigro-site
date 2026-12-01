<?php

require_once __DIR__ . '/../Core/Database.php';


class CandidaturaController
{
    /* ========================================
       PÁGINA
    ======================================== */

    public function index(): void
    {
        $vagaId =
            trim(
                $_GET['id']
                ?? ''
            );


        $vaga =
            $this->buscarVaga(
                $vagaId
            );


        if (!$vaga) {

            http_response_code(404);

            echo 'Vaga não encontrada.';

            return;
        }


        if (
            empty(
                $_SESSION['candidatura_csrf_token']
            )
        ) {

            $_SESSION['candidatura_csrf_token'] =
                bin2hex(
                    random_bytes(32)
                );
        }


        require __DIR__
            . '/../Views/carreiras/candidatura.php';
    }


    /* ========================================
       SALVA
    ======================================== */

    public function store(): void
    {
        if (
            $_SERVER['REQUEST_METHOD']
            !== 'POST'
        ) {

            http_response_code(405);

            echo 'Método não permitido.';

            return;
        }


        /* ========================================
           VAGA
        ======================================== */

        $vagaId =
            trim(
                $_POST['vaga_id']
                ?? ''
            );


        $vaga =
            $this->buscarVaga(
                $vagaId
            );


        if (!$vaga) {

            $this->redirectError(
                'A vaga selecionada não foi encontrada.',
                ''
            );
        }


        /* ========================================
           CSRF
        ======================================== */

        $tokenSessao =
            $_SESSION['candidatura_csrf_token']
            ?? '';

        $tokenFormulario =
            $_POST['candidatura_csrf_token']
            ?? '';


        if (
            $tokenSessao === ''
            || $tokenFormulario === ''
            || !hash_equals(
                $tokenSessao,
                $tokenFormulario
            )
        ) {

            $this->redirectError(
                'Não foi possível validar o formulário. Atualize a página e tente novamente.',
                $vagaId
            );
        }


        /* ========================================
           DADOS
        ======================================== */

        $nome =
            trim(
                $_POST['nome']
                ?? ''
            );

        $email =
            trim(
                $_POST['email']
                ?? ''
            );

        $telefone =
            trim(
                $_POST['telefone']
                ?? ''
            );

        $cidade =
            trim(
                $_POST['cidade']
                ?? ''
            );

        $mensagem =
            trim(
                $_POST['mensagem']
                ?? ''
            );


        $privacidade =
            isset(
                $_POST['privacidade']
            )
            && $_POST['privacidade'] === '1';


        /* ========================================
           OBRIGATÓRIOS
        ======================================== */

        if (
            $nome === ''
            || $email === ''
            || $telefone === ''
            || $cidade === ''
        ) {

            $this->redirectError(
                'Preencha todos os campos obrigatórios.',
                $vagaId
            );
        }


        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $this->redirectError(
                'Informe um endereço de e-mail válido.',
                $vagaId
            );
        }


        if (!$privacidade) {

            $this->redirectError(
                'É necessário confirmar a leitura do Aviso de Privacidade.',
                $vagaId
            );
        }


        /* ========================================
           CURRÍCULO
        ======================================== */

        if (
            !isset(
                $_FILES['curriculo']
            )
        ) {

            $this->redirectError(
                'Selecione um currículo.',
                $vagaId
            );
        }


        $arquivo =
            $_FILES['curriculo'];


        if (
            $arquivo['error']
            !== UPLOAD_ERR_OK
        ) {

            $this->redirectError(
                'Não foi possível receber o currículo.',
                $vagaId
            );
        }


        $tamanhoMaximo =
            5 * 1024 * 1024;


        if (
            $arquivo['size']
            > $tamanhoMaximo
        ) {

            $this->redirectError(
                'O currículo deve ter no máximo 5 MB.',
                $vagaId
            );
        }


        if (
            !is_uploaded_file(
                $arquivo['tmp_name']
            )
        ) {

            $this->redirectError(
                'O arquivo enviado não é válido.',
                $vagaId
            );
        }


        /* ========================================
           EXTENSÃO
        ======================================== */

        $extensaoOriginal =
            strtolower(
                pathinfo(
                    $arquivo['name'],
                    PATHINFO_EXTENSION
                )
            );


        if (
            !in_array(
                $extensaoOriginal,
                [
                    'pdf',
                    'doc',
                    'docx'
                ],
                true
            )
        ) {

            $this->redirectError(
                'Envie um currículo em PDF, DOC ou DOCX.',
                $vagaId
            );
        }


        /* ========================================
           MIME
        ======================================== */

        $finfo =
            new finfo(
                FILEINFO_MIME_TYPE
            );


        $mime =
            $finfo->file(
                $arquivo['tmp_name']
            );


        $arquivoValido =
            false;


        if (
            $extensaoOriginal === 'pdf'
            && $mime === 'application/pdf'
        ) {

            $arquivoValido = true;
        }


        if (
            $extensaoOriginal === 'doc'
            && in_array(
                $mime,
                [
                    'application/msword',
                    'application/octet-stream'
                ],
                true
            )
        ) {

            $arquivoValido = true;
        }


        if (
            $extensaoOriginal === 'docx'
            && in_array(
                $mime,
                [
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/zip',
                    'application/octet-stream'
                ],
                true
            )
        ) {

            $arquivoValido = true;
        }


        if (!$arquivoValido) {

            $this->redirectError(
                'O arquivo enviado não corresponde a um currículo válido.',
                $vagaId
            );
        }


        /* ========================================
           NOME SEGURO
        ======================================== */

        $nomeSeguro =
            bin2hex(
                random_bytes(20)
            )
            . '.'
            . $extensaoOriginal;


        /* ========================================
           DIRETÓRIO
        ======================================== */

        $diretorio =
            dirname(
                __DIR__,
                2
            )
            . DIRECTORY_SEPARATOR
            . 'storage'
            . DIRECTORY_SEPARATOR
            . 'curriculos'
            . DIRECTORY_SEPARATOR
            . 'candidaturas'
            . DIRECTORY_SEPARATOR;


        if (!is_dir($diretorio)) {

            if (
                !mkdir(
                    $diretorio,
                    0755,
                    true
                )
            ) {

                $this->redirectError(
                    'Não foi possível preparar o armazenamento do currículo.',
                    $vagaId
                );
            }
        }


        $destino =
            $diretorio
            . $nomeSeguro;


        if (
            !move_uploaded_file(
                $arquivo['tmp_name'],
                $destino
            )
        ) {

            $this->redirectError(
                'Não foi possível salvar o currículo.',
                $vagaId
            );
        }


        $nomeOriginal =
            basename(
                $arquivo['name']
            );


        /* ========================================
           BANCO
        ======================================== */

        try {

            $pdo =
                Database::connect();


            $sql = "
                INSERT INTO candidaturas
                (
                    vaga_id,
                    vaga_titulo,
                    vaga_setor,
                    nome,
                    email,
                    telefone,
                    cidade,
                    mensagem,
                    curriculo_nome_original,
                    curriculo_arquivo,
                    consentimento_lgpd,
                    consentimento_em,
                    status
                )
                VALUES
                (
                    :vaga_id,
                    :vaga_titulo,
                    :vaga_setor,
                    :nome,
                    :email,
                    :telefone,
                    :cidade,
                    :mensagem,
                    :curriculo_nome_original,
                    :curriculo_arquivo,
                    1,
                    NOW(),
                    'novo'
                )
            ";


            $stmt =
                $pdo->prepare(
                    $sql
                );


            $stmt->execute([

                ':vaga_id' =>
                    $vaga['id'],

                ':vaga_titulo' =>
                    $vaga['titulo'],

                ':vaga_setor' =>
                    $vaga['setor']
                    ?? null,

                ':nome' =>
                    $nome,

                ':email' =>
                    $email,

                ':telefone' =>
                    $telefone,

                ':cidade' =>
                    $cidade,

                ':mensagem' =>
                    $mensagem !== ''
                        ? $mensagem
                        : null,

                ':curriculo_nome_original' =>
                    $nomeOriginal,

                ':curriculo_arquivo' =>
                    $nomeSeguro,
            ]);


        } catch (Throwable $e) {

            if (
                file_exists(
                    $destino
                )
            ) {

                unlink(
                    $destino
                );
            }


            error_log(
                'Erro candidatura AVIGRO: '
                . $e->getMessage()
            );


            $this->redirectError(
                'Não foi possível concluir sua candidatura. Tente novamente.',
                $vagaId
            );
        }


        /* ========================================
           SUCESSO
        ======================================== */

        $_SESSION['candidatura_success'] =
            'Candidatura enviada com sucesso!';


        $_SESSION['candidatura_csrf_token'] =
            bin2hex(
                random_bytes(32)
            );


        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=candidatar&id='
            . urlencode(
                $vagaId
            )
        );

        exit;
    }


    /* ========================================
       BUSCA VAGA
    ======================================== */

    private function buscarVaga(
        string $id
    ): ?array {

        if ($id === '') {

            return null;
        }


        try {

            $pdo =
                Database::connect();


            $stmt =
                $pdo->prepare(
                    '
                    SELECT
                        slug AS id,
                        titulo,
                        setor,
                        localizacao AS local
                    FROM vagas
                    WHERE slug = :slug
                      AND status = :status
                    LIMIT 1
                    '
                );


            $stmt->execute([
                ':slug' => $id,
                ':status' => 'publicada'
            ]);


            $vaga =
                $stmt->fetch();


            if (!$vaga) {

                return null;
            }


            return $vaga;


        } catch (Throwable $e) {

            error_log(
                'Erro ao buscar vaga para candidatura AVIGRO: '
                . $e->getMessage()
            );


            return null;
        }
    }


    /* ========================================
       ERRO
    ======================================== */

    private function redirectError(
        string $mensagem,
        string $vagaId
    ): void {

        $_SESSION['candidatura_error'] =
            $mensagem;


        if ($vagaId !== '') {

            header(
                'Location: /Site_Avigro_MVC/public/index.php?route=candidatar&id='
                . urlencode(
                    $vagaId
                )
            );

        } else {

            header(
                'Location: /Site_Avigro_MVC/public/index.php?route=trabalhe-conosco'
            );
        }


        exit;
    }
}
