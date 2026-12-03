<?php

final class AppUrl
{
    private static ?string $basePath = null;

    public static function basePath(): string
    {
        if (self::$basePath !== null) {
            return self::$basePath;
        }

        $base = getenv('APP_BASE_PATH');
        if ($base === false) {
            $script = $_SERVER['SCRIPT_NAME'] ?? '';
            $base = str_ends_with($script, '/index.php') ? substr($script, 0, -strlen('/index.php')) : '';
        }

        $base = rtrim($base, '/');
        if (preg_match('#\A(?:/(?!\.{1,2}(?:/|\z))[A-Za-z0-9._~-]+)*\z#', $base) !== 1) {
            throw new InvalidArgumentException('APP_BASE_PATH deve ser um caminho como / ou /pasta/public.');
        }

        return self::$basePath = $base;
    }

    public static function path(string $path = ''): string
    {
        return self::basePath() . '/' . ltrim($path, '/');
    }
}
