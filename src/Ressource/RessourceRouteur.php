<?php

require_once __DIR__ . '/Controller/RessourceController.php';

class RessourceRouteur {
    public function __construct(private RessourceController $ressourceController) {}

    public function router() : void {
        // TODO Route par défaut provisoire : à changer quand la liste des ressources (UC04) existera.
        $route = $_GET['route'] ?? 'formulaire_ajout';

        switch ($route) {
            case 'formulaire_ajout':
                $this->ressourceController->formulaireAjout();
                break;
            case 'ajouter':
                $this->ressourceController->ajouter();
                break;
            default:
                http_response_code(404);
                die('Erreur : aucune route correspondante.');
                break;
        }
    }
}
