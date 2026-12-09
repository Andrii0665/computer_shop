<?php

class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $cfg = $GLOBALS['config']['db'];

            $dns = "mysql:host={$cfg['host']};dbname={$cfg['name']};charset={$cfg['charset']}";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            self::$pdo = new PDO($dns, $cfg['user'], $cfg['pass'], $options);
        }

        return self::$pdo;
    }
}