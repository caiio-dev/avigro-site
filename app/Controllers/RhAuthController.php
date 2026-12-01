<?php

require_once __DIR__
    . '/../Core/Database.php';

require_once __DIR__
    . '/../Middleware/RhAuth.php';


class RhAuthController
{
    /* ========================================
       LOGIN
    ======================================== */

    public function login(): void
    {
        if (RhAuth::check()) {

            header(
                'Location: /Site_Avigro_MVC/public/index.php?route=rh'
            );

            exit;
        }


        if (
            empty(
                $_SESSION['rh_login_csrf']
            )
        ) {

            $_SESSION['rh_login_csrf'] =
                bin2hex(
                    random_bytes(32)
                );
        }


        require __DIR__
            . '/../Views/rh/login.php';
    }


    /* ========================================
       AUTENTICAÇÃO
    ======================================== */

    public function authenticate(): void
    {
        if (
            $_SERVER['REQUEST_METHOD']
            !== 'POST'
        ) {

            http_response_code(405);

            exit(
                'Método não permitido.'
            );
        }


        /* ========================================
           CSRF
        ======================================== */

        $tokenSessao =
            $_SESSION['rh_login_csrf']
            ?? '';

        $tokenFormulario =
            $_POST['rh_login_csrf']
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
                'Não foi possível validar o acesso. Atualize a página e tente novamente.'
            );
        }


        /* ========================================
           LIMITE DE TENTATIVAS
        ======================================== */

        $agora =
            time();


        $tentativas =
            $_SESSION['rh_login_attempts']
            ?? [];


        /*
         * Mantém somente tentativas
         * dos últimos 10 minutos.
         */

        $tentativas =
            array_filter(
                $tentativas,
                function ($timestamp) use ($agora) {

                    return
                        ($agora - $timestamp)
                        < 600;
                }
            );


        if (
            count($tentativas)
            >= 5
        ) {

            $this->redirectError(
                'Muitas tentativas de acesso. Aguarde alguns minutos e tente novamente.'
            );
        }


        /* ========================================
           DADOS
        ======================================== */

        $email =
            strtolower(
                trim(
                    $_POST['email']
                    ?? ''
                )
            );

        $senha =
            (string) (
                $_POST['senha']
                ?? ''
            );


        if (
            $email === ''
            || $senha === ''
        ) {

            $this->registrarTentativa(
                $tentativas,
                $agora
            );

            $this->redirectError(
                'Informe o e-mail e a senha.'
            );
        }


        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $this->registrarTentativa(
                $tentativas,
                $agora
            );

            $this->redirectError(
                'E-mail ou senha inválidos.'
            );
        }


        /* ========================================
           BUSCA USUÁRIO
        ======================================== */

        try {

            $pdo =
                Database::connect();


            $stmt =
                $pdo->prepare(
                    '
                    SELECT
                        id,
                        nome,
                        email,
                        senha_hash,
                        perfil,
                        ativo
                    FROM usuarios_rh
                    WHERE email = :email
                    LIMIT 1
                    '
                );


            $stmt->execute([
                ':email' => $email
            ]);


            $usuario =
                $stmt->fetch();


        } catch (Throwable $e) {

            error_log(
                'Erro login RH AVIGRO: '
                . $e->getMessage()
            );


            $this->redirectError(
                'Não foi possível realizar o acesso neste momento.'
            );
        }


        /* ========================================
           VALIDA USUÁRIO
        ======================================== */

        if (
            !$usuario
            || (int) $usuario['ativo'] !== 1
            || !password_verify(
                $senha,
                $usuario['senha_hash']
            )
        ) {

            $this->registrarTentativa(
                $tentativas,
                $agora
            );


            $this->redirectError(
                'E-mail ou senha inválidos.'
            );
        }


        /* ========================================
           LOGIN VÁLIDO
        ======================================== */

        session_regenerate_id(
            true
        );


        $_SESSION['rh_user_id'] =
            (int) $usuario['id'];

        $_SESSION['rh_user_name'] =
            $usuario['nome'];

        $_SESSION['rh_user_email'] =
            $usuario['email'];

        $_SESSION['rh_user_profile'] =
            $usuario['perfil'];


        unset(
            $_SESSION['rh_login_attempts']
        );


        /*
         * Token utilizado em ações internas,
         * inclusive logout.
         */

        $_SESSION['rh_csrf_token'] =
            bin2hex(
                random_bytes(32)
            );


        /*
         * Renova token da tela de login.
         */

        $_SESSION['rh_login_csrf'] =
            bin2hex(
                random_bytes(32)
            );


        /* ========================================
           ÚLTIMO LOGIN
        ======================================== */

        try {

            $stmt =
                $pdo->prepare(
                    '
                    UPDATE usuarios_rh
                    SET ultimo_login = NOW()
                    WHERE id = :id
                    '
                );


            $stmt->execute([
                ':id' =>
                    $usuario['id']
            ]);


        } catch (Throwable $e) {

            error_log(
                'Erro ao atualizar último login RH: '
                . $e->getMessage()
            );
        }


        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=rh'
        );

        exit;
    }


    /* ========================================
       LOGOUT
    ======================================== */

    public function logout(): void
    {
        RhAuth::requireLogin();


        if (
            $_SERVER['REQUEST_METHOD']
            !== 'POST'
        ) {

            http_response_code(405);

            exit(
                'Método não permitido.'
            );
        }


        $tokenSessao =
            $_SESSION['rh_csrf_token']
            ?? '';

        $tokenFormulario =
            $_POST['rh_csrf_token']
            ?? '';


        if (
            $tokenSessao === ''
            || $tokenFormulario === ''
            || !hash_equals(
                $tokenSessao,
                $tokenFormulario
            )
        ) {

            http_response_code(403);

            exit(
                'Não foi possível validar a solicitação.'
            );
        }


        unset(
            $_SESSION['rh_user_id'],
            $_SESSION['rh_user_name'],
            $_SESSION['rh_user_email'],
            $_SESSION['rh_user_profile'],
            $_SESSION['rh_csrf_token']
        );


        session_regenerate_id(
            true
        );


        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=rh/login'
        );

        exit;
    }


    /* ========================================
       REGISTRA TENTATIVA
    ======================================== */

    private function registrarTentativa(
        array $tentativas,
        int $agora
    ): void {

        $tentativas[] =
            $agora;


        $_SESSION['rh_login_attempts'] =
            $tentativas;
    }


    /* ========================================
       REDIRECT ERRO
    ======================================== */

    private function redirectError(
        string $mensagem
    ): void {

        $_SESSION['rh_login_error'] =
            $mensagem;


        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=rh/login'
        );

        exit;
    }
}