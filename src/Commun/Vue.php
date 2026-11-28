<?php

require_once __DIR__ . '/../Commun/Template.php';

abstract class Vue {
    protected function debutePage() : void {
        ob_start();
    }

    protected function affichePage(string $titre) : void {
        $contenu = ob_get_clean();
        Template::afficher($titre, $contenu);
    }


}