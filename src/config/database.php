<?php

class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $host   = getenv('DB_HOST') ?: 'db';
            $port   = getenv('DB_PORT') ?: '3306';
            $dbname = getenv('DB_NAME') ?: 'reseausocial';
            $user   = getenv('DB_USER') ?: 'reseausocial';
            $pass   = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'reseausocial';

            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $dbname);

            try {
                self::$pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                error_log('SocialFlow DB error: ' . $e->getMessage());
                http_response_code(500);
                if (getenv('APP_ENV') === 'development') {
                    die('Erreur de connexion a la base de donnees : ' . $e->getMessage());
                }
                die('Erreur interne de connexion a la base de donnees.');
            }
        }

        return self::$pdo;
    }
}
