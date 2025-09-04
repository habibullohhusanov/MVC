<?php

namespace App\Core;

use PDO;

class Database {
    protected $pdo;
    public static function connect($config)
    {
        if (!self::$pdo) {
            self::$pdo = new PDO("{$config['type']}:host={$config['servername']};dbname={$config['dbname']};charset=utf8", $config['username'], $config['password']);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$pdo;
    }
}