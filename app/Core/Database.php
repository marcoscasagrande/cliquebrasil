<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Conexão única (singleton) com o banco via PDO.
 */
class Database
{
    private static ?PDO $instance = null;

    public static function pdo(): PDO
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);

                // Alinha o fuso horário da conexão com o do PHP (config.php).
                // Sem isso, NOW() do MySQL pode ficar horas à frente/atrás do
                // horário "local" da aplicação — quebrando agendamento de posts,
                // recuperação de senha por e-mail e o bloqueio de login por tempo.
                $offset = date('P'); // ex: "-04:00"
                self::$instance->exec("SET time_zone = '{$offset}'");
            } catch (PDOException $e) {
                if (APP_ENV === 'development') {
                    die('Erro de conexão com o banco: ' . $e->getMessage());
                }
                die('Não foi possível conectar ao banco de dados. Verifique config/config.php.');
            }
        }

        return self::$instance;
    }
}
