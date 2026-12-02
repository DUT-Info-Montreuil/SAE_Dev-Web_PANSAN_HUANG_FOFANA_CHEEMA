<?php

abstract class BDD {
    protected static ?PDO $pdo = null;

    public function __construct() {
        if (self::$pdo === null) {
            $host = 'database-etudiants';
            $port = 3306;
            $dbname = 'dutinfopw20166';
            $username = 'dutinfopw20166';
            $password = 'jebesymy';

            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $dbname);

            self::$pdo = new PDO($dsn, $username, $password);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
    }
}
