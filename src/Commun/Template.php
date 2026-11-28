<?php

class Template {
    public static function afficher(string $titre, string $contenu) {
        require __DIR__ . '/templates.php/page.php';
    }
}