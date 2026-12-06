<?php

require_once __DIR__ . '/Controller/RessourceAjaxController.php';

class RessourceAjaxRouter
{
    private RessourceAjaxController $controleur;

    public function __construct(RessourceAjaxController $controleur)
    {
        $this->controleur = $controleur;
    }

    public function router(): void
    {
        $action = $_GET['action'] ?? null;

        if (!is_string($action)) {
            Json::repondre(['erreur' => 'Action invalide'], 400);
        }

        switch ($action) {
            case 'etat':
                $this->controleur->etat();
                break;

            case 'basculer':
                $this->controleur->basculer();
                break;

            default:
                Json::repondre(['erreur' => 'Action inconnue'], 404);
        }
    }
}
