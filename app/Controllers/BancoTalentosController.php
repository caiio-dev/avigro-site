<?php

require_once __DIR__ . '/../Core/Database.php';

class BancoTalentosController
{
    public function store(): void
    {
        /* ========================================
           GARANTE QUE É POST
        ======================================== */

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectError(
                'Método de envio inválido.'
            );
        }


        /* ========================================
           VALIDAÇÃO CSRF
        ======================================== */

        $tokenSessao =
            $_SESSION['talent_csrf_token']
            ?? '';

        $tokenFormulario =
            $_POST['talent_csrf_token']
            ?? '';


        if ($tokenSessao === '') {

            $this->redirectError(
                'A sessão do formulário expirou. Atualize a página e tente novamente.'
            );
        }


        if ($tokenFormulario === '') {

            $this->redirectError(
                'O formulário não enviou o token de segurança. Atualize a página e tente novamente.'
            );
        }


        if (
            !hash_equals(
                $tokenSessao,
                $tokenFormulario
            )
        ) {

            $this->redirectError(
                'Não foi possível validar o formulário. Atualize a página e tente novamente.'
            );
        }


        /* ========================================
           RECEBE OS DADOS
        ======================================== */

        $nome =
            trim($_POST['nome'] ?? '');

        $email =
            trim($_POST['email'] ?? '');

        $telefone =
            trim($_POST['telefone'] ?? '');

        $cidade =
            trim($_POST['cidade'] ?? '');

        $area =
            trim($_POST['area'] ?? '');

        $mensagem =
            trim($_POST['mensagem'] ?? '');

        $privacidade =
            isset($_POST['privacidade'])
            && $_POST['privacidade'] === '1';


        /* ========================================
           CAMPOS OBRIGATÓRIOS
        ======================================== */

        if (
            $nome === ''
            || $email === ''
            || $telefone === ''
            || $cidade === ''
            || $area === ''
        ) {

            $this->redirectError(
                'Preencha todos os campos obrigatórios.'
            );
        }


        /* ========================================
           EMAIL
        ======================================== */

        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $this->redirectError(
                'Informe um endereço de e-mail válido.'
            );
        }


        /* ========================================
           LGPD
        ======================================== */

        if (!$privacidade) {

            $this->redirectError(
                'É necessário confirmar a leitura do Aviso de Privacidade.'
            );
        }


        /* ========================================
           CURRÍCULO
        ======================================== */

        if (!isset($_FILES['curriculo'])) {

            $this->redirectError(
                'Selecione um currículo.'
            );
        }


        if (
            $_FILES['curriculo']['error']
            !== UPLOAD_ERR_OK
        ) {

            $this->redirectError(
                'Não foi possível receber o currículo. Tente novamente.'
            );
        }


        $arquivo =
            $_FILES['curriculo'];


        /* ========================================
           TAMANHO
           5 MB
        ======================================== */

        $tamanhoMaximo =
            5 * 1024 * 1024;


        if (
            $arquivo['size']
            > $tamanhoMaximo
        ) {

            $this->redirectError(
                'O currículo deve ter no máximo 5 MB.'
            );
        }


        /* ========================================
           VERIFICA SE É UPLOAD REAL
        ======================================== */

        if (
            !is_uploaded_file(
                $arquivo['tmp_name']
            )
        ) {

            $this->redirectError(
                'O arquivo enviado não é válido.'
            );
        }


        /* ========================================
           MIME TYPE
        ======================================== */

        if (!class_exists('finfo')) {

            $this->redirectError(
                'A extensão Fileinfo do PHP não está habilitada.'
            );
        }


        $finfo =
            new finfo(
                FILEINFO_MIME_TYPE
            );


        $mime =
            $finfo->file(
                $arquivo['tmp_name']
            );


        $tiposPermitidos = [

            'application/pdf'
            => 'pdf',

            'application/msword'
            => 'doc',

            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            => 'docx',

            'application/zip'
            => 'docx',
        ];


        if (
            !isset(
                $tiposPermitidos[$mime]
            )
        ) {

            $this->redirectError(
                'Formato não permitido. Envie um currículo em PDF, DOC ou DOCX.'
            );
        }


        $extensao =
            $tiposPermitidos[$mime];


        /* ========================================
           GERA NOME SEGURO
        ======================================== */

        try {

            $nomeSeguro =
                bin2hex(
                    random_bytes(20)
                )
                . '.'
                . $extensao;
        } catch (Throwable $e) {

            $this->redirectError(
                'Não foi possível processar o currículo.'
            );
        }


        /* ========================================
           DIRETÓRIO
        ======================================== */

        $diretorio =
            dirname(__DIR__, 2)
            . DIRECTORY_SEPARATOR
            . 'storage'
            . DIRECTORY_SEPARATOR
            . 'curriculos'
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
                    'Não foi possível preparar a pasta de currículos.'
                );
            }
        }


        /* ========================================
           DESTINO
        ======================================== */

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
                'Não foi possível salvar o currículo.'
            );
        }


        /* ========================================
           NOME ORIGINAL
        ======================================== */

        $nomeOriginal =
            basename(
                $arquivo['name']
            );


        /* ========================================
           SALVA NO BANCO
        ======================================== */

        try {

            $pdo =
                Database::connect();


            $sql = "
                INSERT INTO banco_talentos
                (
                    nome,
                    email,
                    telefone,
                    cidade,
                    area_interesse,
                    mensagem,
                    curriculo_nome_original,
                    curriculo_arquivo,
                    consentimento_lgpd,
                    consentimento_em,
                    status
                )
                VALUES
                (
                    :nome,
                    :email,
                    :telefone,
                    :cidade,
                    :area,
                    :mensagem,
                    :curriculo_nome_original,
                    :curriculo_arquivo,
                    1,
                    NOW(),
                    'novo'
                )
            ";


            $stmt =
                $pdo->prepare($sql);


            $stmt->execute([

                ':nome' =>
                $nome,

                ':email' =>
                $email,

                ':telefone' =>
                $telefone,

                ':cidade' =>
                $cidade,

                ':area' =>
                $area,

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
                isset($destino)
                && file_exists($destino)
            ) {
                unlink($destino);
            }

            error_log('Erro no Banco de Talentos AVIGRO. Código: ' . $e->getCode());

            $this->redirectError(
                'Erro no banco.'
            );
        }


        /* ========================================
           SUCESSO
        ======================================== */

        $_SESSION['talent_success'] =
            'Currículo cadastrado com sucesso! Seus dados foram enviados para o Banco de Talentos da AVIGRO.';


        /*
         * Token usado.
         * Gera um novo para o próximo envio.
         */

        $_SESSION['talent_csrf_token'] =
            bin2hex(
                random_bytes(32)
            );


        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=trabalhe-conosco#banco-talentos'
        );

        exit;
    }


    /* ========================================
       REDIRECIONA ERRO
    ======================================== */

    private function redirectError(
        string $mensagem
    ): void {

        $_SESSION['talent_error'] =
            $mensagem;


        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=trabalhe-conosco#banco-talentos'
        );

        exit;
    }
}
