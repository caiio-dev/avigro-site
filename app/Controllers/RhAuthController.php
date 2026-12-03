<?php

require_once __DIR__ . '/../Core/AppUrl.php';
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../Core/RhLoginThrottle.php';
require_once __DIR__ . '/../Middleware/RhAuth.php';

class RhAuthController
{
    // Hash de teste para igualar o trabalho de verificação quando não há conta ativa.
    private const HASH_FICTICIO = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKo1TYTH.lie0wlgJnSps8wqljZVkq';
    private const ERRO_CREDENCIAIS = 'E-mail ou senha inválidos.';
    private const ERRO_BLOQUEIO = 'Muitas tentativas de acesso. Tente novamente mais tarde.';
    private const ERRO_INDISPONIVEL = 'Não foi possível realizar o acesso neste momento.';

    public function login(): void
    {
        if (RhAuth::check()) {
            header('Location: ' . AppUrl::path('/index.php?route=rh'));
            exit;
        }

        if (empty($_SESSION['rh_login_csrf'])) {
            $_SESSION['rh_login_csrf'] = bin2hex(random_bytes(32));
        }

        require __DIR__ . '/../Views/rh/login.php';
    }

    public function authenticate(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        if (!$this->tokenValido('rh_login_csrf')) {
            $this->redirectError('Não foi possível validar o acesso. Atualize a página e tente novamente.');
        }

        $email = $_POST['email'] ?? '';
        if (!is_string($email)) {
            $this->redirectError(self::ERRO_CREDENCIAIS);
        }
        $email = strtolower(trim($email));
        if (strlen($email) > 180 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirectError(self::ERRO_CREDENCIAIS);
        }

        $senha = $_POST['senha'] ?? '';
        $senhaValida = is_string($senha) && $senha !== '' && !str_contains($senha, "\0");

        try {
            $pdo = Database::connect();
            $stmt = $pdo->prepare(
                'SELECT id, nome, email, senha_hash, perfil, ativo FROM usuarios_rh WHERE email = :email LIMIT 1'
            );
            $stmt->execute(['email' => $email]);
            $usuario = $stmt->fetch();

            $identidade = $usuario ? 'conta:' . $usuario['id'] : 'email:' . $email;
            $contaAtiva = $usuario && (int) $usuario['ativo'] === 1;
            $hash = $contaAtiva ? $usuario['senha_hash'] : self::HASH_FICTICIO;

            $resultado = (new RhLoginThrottle($pdo))->tentar(
                $identidade,
                static function () use ($contaAtiva, $senhaValida, $senha, $hash): bool {
                    $confere = password_verify($senhaValida ? $senha : '', $hash);
                    return $contaAtiva && $senhaValida && $confere;
                }
            );
        } catch (Throwable $e) {
            error_log('RH: indisponibilidade na autenticação ou no limite de tentativas.');
            $this->redirectError(self::ERRO_INDISPONIVEL);
        }

        if ($resultado === RhLoginThrottle::BLOQUEADO) {
            $this->redirectError(self::ERRO_BLOQUEIO);
        }
        if ($resultado !== RhLoginThrottle::SUCESSO) {
            $this->redirectError(self::ERRO_CREDENCIAIS);
        }

        if (!@session_regenerate_id(true)) {
            error_log('RH: falha ao renovar a sessão após login.');
            $this->redirectError(self::ERRO_INDISPONIVEL);
        }

        $_SESSION['rh_user_id'] = (int) $usuario['id'];
        $_SESSION['rh_user_name'] = $usuario['nome'];
        $_SESSION['rh_user_email'] = $usuario['email'];
        $_SESSION['rh_user_profile'] = $usuario['perfil'];
        $_SESSION['rh_last_activity'] = time();
        $_SESSION['rh_csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['rh_login_csrf'] = bin2hex(random_bytes(32));

        try {
            $stmt = $pdo->prepare('UPDATE usuarios_rh SET ultimo_login = NOW() WHERE id = :id');
            $stmt->execute(['id' => $usuario['id']]);
        } catch (Throwable $e) {
            error_log('RH: falha ao atualizar o último login.');
        }

        header('Location: ' . AppUrl::path('/index.php?route=rh'));
        exit;
    }

    public function logout(): void
    {
        RhAuth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método não permitido.');
        }

        if (!$this->tokenValido('rh_csrf_token')) {
            http_response_code(403);
            exit('Não foi possível validar a solicitação.');
        }

        RhAuth::encerrarSessao();
        header('Location: ' . AppUrl::path('/index.php?route=rh/login'));
        exit;
    }

    private function tokenValido(string $campo): bool
    {
        $esperado = $_SESSION[$campo] ?? null;
        $recebido = $_POST[$campo] ?? null;

        return is_string($esperado) && $esperado !== '' &&
            is_string($recebido) && $recebido !== '' &&
            hash_equals($esperado, $recebido);
    }

    private function redirectError(string $mensagem): never
    {
        $_SESSION['rh_login_error'] = $mensagem;
        header('Location: ' . AppUrl::path('/index.php?route=rh/login'));
        exit;
    }
}
