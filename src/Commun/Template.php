<?php

require_once __DIR__ . '/../Commun/Csrf.php';

class Template {
    public static function afficher(string $titre, string $contenu, array $contexte = []) {
        require __DIR__ . '/templates.php/page.php';
    }
}