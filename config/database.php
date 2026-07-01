<?php

class Database
{
    private static $host = 'localhost';
    private static $dbname = 'aams_db';
    private static $username = 'root';
    private static $password = '';
    private static $conn = null;

    public static function connect()
    {
        if (self::$conn === null) {

            $dsn = "mysql:host=" . self::$host .
                   ";dbname=" . self::$dbname .
                   ";charset=utf8mb4";

            try {

                self::$conn = new PDO(
                    $dsn,
                    self::$username,
                    self::$password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );

            } catch (PDOException $e) {

                die("Database Connection Failed : " . $e->getMessage());

            }
        }

        return self::$conn;
    }
}