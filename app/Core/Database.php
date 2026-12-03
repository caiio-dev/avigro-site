<?php

final class DatabaseUnavailableException extends RuntimeException
{
}

class Database
{
    private static ?PDO $connection = null;

    public static function connect(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $config = self::configuracao();
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['DB_HOST'],
            $config['DB_PORT'],
            $config['DB_NAME']
        );

        try {
            self::$connection = new PDO(
                $dsn,
                $config['DB_USER'],
                $config['DB_PASS'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException) {
            throw self::falha('Confira as variáveis DB_*, o serviço MySQL/MariaDB e a extensão pdo_mysql.');
        }

        return self::$connection;
    }

    private static function configuracao(): array
    {
        $local = getenv('APP_ENV') === 'local';
        $config = [];
        $faltando = [];

        foreach (['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $variavel) {
            $valor = getenv($variavel);
            $vazioPermitido = $variavel === 'DB_PASS' && $local;
            if ($valor === false || (!$vazioPermitido && trim($valor) === '')) {
                $faltando[] = $variavel;
                continue;
            }

            $config[$variavel] = $variavel === 'DB_PASS' ? $valor : trim($valor);
        }

        if ($faltando !== []) {
            throw self::falha('Configure as variáveis ' . implode(', ', $faltando) . '.');
        }

        $host = $config['DB_HOST'];
        if (preg_match('/\A[A-Za-z0-9][A-Za-z0-9.-]*\z/', $host) !== 1
            && filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) === false
        ) {
            throw self::falha('DB_HOST deve conter um endereço IP ou nome de servidor.');
        }
        if (filter_var($config['DB_PORT'], FILTER_VALIDATE_INT, ['options' => [
            'min_range' => 1,
            'max_range' => 65535,
        ]]) === false) {
            throw self::falha('DB_PORT deve ser um inteiro entre 1 e 65535.');
        }
        if (preg_match('/\A[A-Za-z0-9_-]+\z/', $config['DB_NAME']) !== 1) {
            throw self::falha('DB_NAME deve conter apenas letras, números, hífen ou sublinhado.');
        }

        return $config;
    }

    private static function falha(string $diagnostico): DatabaseUnavailableException
    {
        $mensagem = 'Não foi possível acessar o banco de dados.';
        if (getenv('APP_ENV') === 'local') {
            $mensagem .= ' ' . $diagnostico;
        }

        error_log($mensagem);
        return new DatabaseUnavailableException($mensagem);
    }
}
