<?php

abstract class BDD {
    protected static ?PDO $pdo = null;

    public function __construct() {
        if (self::$pdo === null) {
            
        }
    }
}