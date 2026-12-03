<?php

require_once __DIR__ . '/../Core/AppUrl.php';
require_once __DIR__ . '/../Core/Database.php';

class RhAuth
{
    private const INATIVIDADE_SEGUNDOS = 1800;

    private static ?int $usuarioValidado = null;

    public static function check(): bool
    {
        $id = (int) ($_SESSION['rh_user_id'] ?? 0);
        if ($id < 1) {
            return false;
        }

        $agora = time();
        $ultimaAtividade = $_SESSION['rh_last_activity'] ?? null;
        if (!is_int($ultimaAtividade) || $agora - $ultimaAtividade >= self::INATIVIDADE_SEGUNDOS) {
            self::encerrarSessao();
            return false;
        }

        if (self::$usuarioValidado !== $id) {
            try {
                $stmt = Database::connect()->prepare('SELECT ativo FROM usuarios_rh WHERE id = :id');
                $stmt->execute(['id' => $id]);
                $ativo = $stmt->fetchColumn();
            } catch (Throwable $e) {
                error_log('RH: indisponibilidade ao revalidar sessão.');
                $_SESSION['rh_login_error'] = 'Não foi possível validar o acesso neste momento.';
                return false;
            }

            if ((int) $ativo !== 1) {
                self::encerrarSessao();
                return false;
            }
            self::$usuarioValidado = $id;
        }

        $_SESSION['rh_last_activity'] = $agora;
        return true;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: ' . AppUrl::path('/index.php?route=rh/login'));
            exit;
        }
    }

    public static function encerrarSessao(): void
    {
        self::$usuarioValidado = null;
        unset(
            $_SESSION['rh_user_id'],
            $_SESSION['rh_user_name'],
            $_SESSION['rh_user_email'],
            $_SESSION['rh_user_profile'],
            $_SESSION['rh_last_activity'],
            $_SESSION['rh_csrf_token'],
            $_SESSION['rh_login_csrf'],
            $_SESSION['rh_login_error']
        );

        if (!@session_regenerate_id(true)) {
            error_log('RH: falha ao renovar a sessão ao encerrar a autenticação.');
        }
    }

    public static function userId(): ?int
    {
        return self::check() ? (int) $_SESSION['rh_user_id'] : null;
    }

    public static function userName(): string
    {
        return $_SESSION['rh_user_name'] ?? '';
    }

    public static function userProfile(): string
    {
        return $_SESSION['rh_user_profile'] ?? '';
    }
}
