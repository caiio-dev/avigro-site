<?php

class RhAuth
{
    public static function check(): bool
    {
        return !empty(
            $_SESSION['rh_user_id']
        );
    }


    public static function requireLogin(): void
    {
        if (!self::check()) {

            header(
                'Location: /Site_Avigro_MVC/public/index.php?route=rh/login'
            );

            exit;
        }
    }


    public static function userId(): ?int
    {
        if (!self::check()) {
            return null;
        }

        return (int)
            $_SESSION['rh_user_id'];
    }


    public static function userName(): string
    {
        return
            $_SESSION['rh_user_name']
            ?? '';
    }


    public static function userProfile(): string
    {
        return
            $_SESSION['rh_user_profile']
            ?? '';
    }
}