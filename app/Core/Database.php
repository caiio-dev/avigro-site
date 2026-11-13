<?php

class Database
{
    private static ?PDO $connection = null;

    public static function connect(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $host = '127.0.0.1';
        $port = '3306';
        $database = 'avigro_site';
        $username = 'root';
        $password = '';

        $dsn =
            "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";

        try {

            self::$connection = new PDO(
                $dsn,
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE =>
                        PDO::ERRMODE_EXCEPTION,

                    PDO::ATTR_DEFAULT_FETCH_MODE =>
                        PDO::FETCH_ASSOC,

                    PDO::ATTR_EMULATE_PREPARES =>
                        false,
                ]
            );

            return self::$connection;

        } catch (PDOException $e) {

            throw new RuntimeException(
                'Erro de conexão com o banco: '
                . $e->getMessage()
            );
        }
    }
}