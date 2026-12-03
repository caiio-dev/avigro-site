<?php

require_once __DIR__ . '/../Core/AppUrl.php';
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/Curriculo.php';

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


        Curriculo::rejeitarRequisicaoGrande();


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
        try {
            $curriculo = Curriculo::salvar($_FILES['curriculo'] ?? null, false);
        } catch (DomainException $e) {
            $this->redirectError($e->getMessage());
        } catch (Throwable $e) {
            error_log('Banco de Talentos AVIGRO: falha ao processar currículo.');
            $this->redirectError('Não foi possível processar o currículo. Tente novamente.');
        }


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
                $curriculo['original'],

                ':curriculo_arquivo' =>
                $curriculo['arquivo'],
            ]);
        } catch (Throwable $e) {

            Curriculo::remover($curriculo['caminho']);
            error_log('Banco de Talentos AVIGRO: falha ao salvar inscrição.');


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
            'Location: ' . AppUrl::path('/index.php?route=trabalhe-conosco#banco-talentos')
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
            'Location: ' . AppUrl::path('/index.php?route=trabalhe-conosco#banco-talentos')
        );

        exit;
    }
}
