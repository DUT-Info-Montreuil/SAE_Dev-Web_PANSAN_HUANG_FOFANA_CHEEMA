<?php

require_once __DIR__ . '/Controller/DossierController.php';

class DossierRouteur {

    public function __construct(private DossierController $dossierController) {}

    public function router() : void {

        $route = $_GET['route'] ?? 'mes_dossiers';

        switch ($route) {
            case 'ajouter':
                $this->dossierController->ajouter();
                break;
            case 'supprimer':
                $this->dossierController->supprimer();
                break;
            case 'mes_dossiers':
                $this->dossierController->liste();
                break;
            default:
                $this->dossierController->liste();
                break;
        }
    }
}