<?php

require_once __DIR__
    . '/../Core/Database.php';

require_once __DIR__
    . '/../Middleware/RhAuth.php';


class RhConfiguracoesController
{
    /* ========================================
       PÁGINA DE CONFIGURAÇÕES
    ======================================== */

    public function index(): void
    {
        RhAuth::requireLogin();


        $usuario = null;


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
                        perfil,
                        ativo
                    FROM usuarios_rh
                    WHERE id = :id
                    LIMIT 1
                    '
                );


            $stmt->execute([
                ':id' =>
                    RhAuth::userId()
            ]);


            $usuario =
                $stmt->fetch(
                    PDO::FETCH_ASSOC
                );


        } catch (Throwable $e) {

            error_log(
                'Erro configurações RH AVIGRO: '
                . $e->getMessage()
            );
        }


        if (!$usuario) {

            http_response_code(404);

            exit(
                'Usuário do RH não encontrado.'
            );
        }


        /* ========================================
           FLASH
        ======================================== */

        $flashSuccess =
            $_SESSION['rh_config_success']
            ?? '';


        $flashError =
            $_SESSION['rh_config_error']
            ?? '';


        unset(
            $_SESSION['rh_config_success'],
            $_SESSION['rh_config_error']
        );


        require __DIR__
            . '/../Views/rh/configuracoes.php';
    }


    /* ========================================
       ATUALIZA CONFIGURAÇÕES
    ======================================== */

    public function update(): void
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


        /* ========================================
           CSRF
        ======================================== */

        $tokenSessao =
            $_SESSION['rh_csrf_token']
            ?? '';


        $tokenFormulario =
            $_POST['csrf_token']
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

            $this->redirectError(
                'Não foi possível validar a solicitação. Atualize a página e tente novamente.'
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


        $senhaAtual =
            (string) (
                $_POST['senha_atual']
                ?? ''
            );


        $novaSenha =
            (string) (
                $_POST['nova_senha']
                ?? ''
            );


        $confirmarSenha =
            (string) (
                $_POST['confirmar_senha']
                ?? ''
            );


        /* ========================================
           VALIDA NOME
        ======================================== */

        if ($nome === '') {

            $this->redirectError(
                'Informe o nome do responsável pelo RH.'
            );
        }


        if (
            mb_strlen($nome)
            < 2
            ||
            mb_strlen($nome)
            > 150
        ) {

            $this->redirectError(
                'O nome deve possuir entre 2 e 150 caracteres.'
            );
        }


        /* ========================================
           SENHA ATUAL OBRIGATÓRIA
        ======================================== */

        if ($senhaAtual === '') {

            $this->redirectError(
                'Informe a senha atual para confirmar a alteração.'
            );
        }


        /* ========================================
           NOVA SENHA
        ======================================== */

        $alterarSenha =
            $novaSenha !== ''
            ||
            $confirmarSenha !== '';


        if ($alterarSenha) {

            if (
                strlen($novaSenha)
                < 8
            ) {

                $this->redirectError(
                    'A nova senha deve possuir pelo menos 8 caracteres.'
                );
            }


            if (
                $novaSenha
                !== $confirmarSenha
            ) {

                $this->redirectError(
                    'A confirmação da nova senha não confere.'
                );
            }


            if (
                $novaSenha
                === $senhaAtual
            ) {

                $this->redirectError(
                    'A nova senha deve ser diferente da senha atual.'
                );
            }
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
                        ativo
                    FROM usuarios_rh
                    WHERE id = :id
                    LIMIT 1
                    '
                );


            $stmt->execute([
                ':id' =>
                    RhAuth::userId()
            ]);


            $usuario =
                $stmt->fetch(
                    PDO::FETCH_ASSOC
                );


        } catch (Throwable $e) {

            error_log(
                'Erro ao buscar usuário RH nas configurações: '
                . $e->getMessage()
            );


            $this->redirectError(
                'Não foi possível validar o usuário neste momento.'
            );
        }


        if (
            !$usuario
            ||
            (int) $usuario['ativo']
            !== 1
        ) {

            $this->redirectError(
                'Usuário do RH não encontrado ou inativo.'
            );
        }


        /* ========================================
           CONFIRMA SENHA ATUAL
        ======================================== */

        if (
            !password_verify(
                $senhaAtual,
                $usuario['senha_hash']
            )
        ) {

            $this->redirectError(
                'A senha atual informada está incorreta.'
            );
        }


        /* ========================================
           ATUALIZA BANCO
        ======================================== */

        try {

            if ($alterarSenha) {

                $senhaHash =
                    password_hash(
                        $novaSenha,
                        PASSWORD_DEFAULT
                    );


                $stmt =
                    $pdo->prepare(
                        '
                        UPDATE usuarios_rh
                        SET
                            nome = :nome,
                            senha_hash = :senha_hash
                        WHERE id = :id
                        '
                    );


                $stmt->execute([

                    ':nome' =>
                        $nome,

                    ':senha_hash' =>
                        $senhaHash,

                    ':id' =>
                        RhAuth::userId(),
                ]);


            } else {

                $stmt =
                    $pdo->prepare(
                        '
                        UPDATE usuarios_rh
                        SET
                            nome = :nome
                        WHERE id = :id
                        '
                    );


                $stmt->execute([

                    ':nome' =>
                        $nome,

                    ':id' =>
                        RhAuth::userId(),
                ]);
            }


        } catch (Throwable $e) {

            error_log(
                'Erro atualização configurações RH AVIGRO: '
                . $e->getMessage()
            );


            $this->redirectError(
                'Não foi possível salvar as alterações.'
            );
        }


        /* ========================================
           ATUALIZA SESSÃO
        ======================================== */

        $_SESSION['rh_user_name'] =
            $nome;


        /*
         * Renova token CSRF.
         */

        $_SESSION['rh_csrf_token'] =
            bin2hex(
                random_bytes(32)
            );


        /*
         * Se a senha mudou, também
         * renovamos o ID da sessão.
         */

        if ($alterarSenha) {

            session_regenerate_id(
                true
            );
        }


        /* ========================================
           SUCESSO
        ======================================== */

        if ($alterarSenha) {

            $_SESSION['rh_config_success'] =
                'Nome do responsável e senha atualizados com sucesso.';

        } else {

            $_SESSION['rh_config_success'] =
                'Nome do responsável atualizado com sucesso.';
        }


        $this->redirect();
    }


    /* ========================================
       REDIRECIONA
    ======================================== */

    private function redirect(): void
    {
        header(
            'Location: /Site_Avigro_MVC/public/index.php?route=rh/configuracoes'
        );

        exit;
    }


    /* ========================================
       ERRO
    ======================================== */

    private function redirectError(
        string $mensagem
    ): void {

        $_SESSION['rh_config_error'] =
            $mensagem;


        $this->redirect();
    }
}