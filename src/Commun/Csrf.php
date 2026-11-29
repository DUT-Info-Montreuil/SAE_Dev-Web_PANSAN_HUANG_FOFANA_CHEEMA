<?php

class Csrf {
    public static function jeton() : string {
        if (!isset($_SESSION['jeton'])) {
            $jeton = bin2hex(random_bytes(32));
            $_SESSION['jeton'] = $jeton;
        }

        return $_SESSION['jeton'];
    }

    public static function verifier(mixed $valeur) : bool {
        return is_string($valeur) && isset($_SESSION['jeton']) && hash_equals($_SESSION['jeton'], $valeur);
    }
}