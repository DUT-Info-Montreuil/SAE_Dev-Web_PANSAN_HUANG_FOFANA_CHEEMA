<?php

class UtilisateurRouteur {
    public function __construct(private UtilisateurController $utilisateurController) {}

    public function router() : void {
        $route = $_GET['route'] ?? null;

        switch ($route) {
            case 'formulaire_connexion':
                $this->utilisateurController->formulaireConnexion();
                break;
            case 'connecter':
                $this->utilisateurController->connecter();
                break;
            case 'deconnecter':
                $this->utilisateurController->deconnecter();
                break;
            default:
                http_response_code(404);
                die('Erreur : aucune route correspondante.');
                break;
        }
    }
}