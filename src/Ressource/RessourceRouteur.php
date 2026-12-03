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
        case 'recherche':
                $this->ressourceController->rechercher();
                break;
            default:
                $this->ressourceController->listeTouteLesRessources();
                break;
        }
    }
}
