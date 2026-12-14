<?php
/**
 * Bonita Shop - Conexión opcional a Base de Datos MySQL (PDO)
 * Si la base de datos aún no fue importada en XAMPP, los Modelos utilizan
 * automáticamente el repositorio estructurado integrado sin interrumpir el sitio.
 */

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $connection = null;
    private static bool $attempted = false;

    private const DB_HOST = '127.0.0.1';
    private const DB_NAME = 'bonita_shop';
    private const DB_USER = 'root';
    private const DB_PASS = '';
    private const DB_CHARSET = 'utf8mb4';

    public static function getConnection(): ?PDO
    {
        if (self::$attempted) {
            return self::$connection;
        }

        self::$attempted = true;

        try {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                self::DB_HOST,
                self::DB_NAME,
                self::DB_CHARSET
            );

            self::$connection = new PDO($dsn, self::DB_USER, self::DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_TIMEOUT            => 2,
            ]);
        } catch (PDOException $e) {
            // Modo sin base de datos activa: fallback limpio al catálogo integrado
            self::$connection = null;
        }

        return self::$connection;
    }
}
