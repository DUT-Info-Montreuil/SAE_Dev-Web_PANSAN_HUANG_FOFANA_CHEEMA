<?php

require_once __DIR__ . '/Controller/RessourceController.php';

class RessourceRouteur {
    public function __construct(private RessourceController $ressourceController) {}

    public function router() : void {
                $route = $_GET['route'] ?? 'liste';

        switch ($route) {
            case 'formulaire_ajout':
                $this->ressourceController->formulaireAjout();
                break;
            case 'ajouter':
                $this->ressourceController->ajouter();
		break;
	     case 'liste':
                $this->ressourceController->liste();
                break;
            default:
                http_response_code(404);
                die('Erreur : aucune route correspondante.');
                break;
        }
    }
}
