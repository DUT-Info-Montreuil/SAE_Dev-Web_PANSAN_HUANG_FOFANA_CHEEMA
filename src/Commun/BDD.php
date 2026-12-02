<?php

abstract class BDD {
    protected static ?PDO $pdo = null;

    public function __construct() {
        if (self::$pdo === null) {
            $host = 'localhost';
            $port = 5432;
            $dbname = 'codeshelf_db';
            $username = 'postgres';
            $password = 'psql_pass';

            $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s', $host, $port, $dbname);

            self::$pdo = new PDO($dsn, $username, $password);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION);

            // mettre app_v1_release comme schéma par defaut
            self::$pdo->exec('SET SEARCH_PATH TO app_v1_release');
        }
    }
}
