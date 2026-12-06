<?php
/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 10 - Shared MariaDB connection (PDO) used by every model
 */

class Database
{
    // XAMPP defaults. Change these if your MariaDB setup is different.
    private const HOST = 'localhost';
    private const NAME = 'nba_stats';
    private const USER = 'root';
    private const PASS = '';

    private static ?PDO $connection = null;

    // Opens the connection once and reuses it. Throws PDOException if MariaDB is not reachable.
    public static function connect(): PDO
    {
        if (self::$connection === null) {
            self::$connection = new PDO(
                'mysql:host=' . self::HOST . ';dbname=' . self::NAME . ';charset=utf8mb4',
                self::USER,
                self::PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }
        return self::$connection;
    }
}
