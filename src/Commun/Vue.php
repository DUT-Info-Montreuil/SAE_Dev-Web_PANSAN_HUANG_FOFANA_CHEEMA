<?php

abstract class Vue {
    public function debutePage() : void {
        ob_start();
    }

    public function affichePage(string $titre) : void {
        $contenu = ob_get_clean();
        Template::afficher($titre, $contenu);
    }


}