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
            case 'rechercher':
                $this->ressourceController->rechercher();
                break;
            case 'telecharger':
		$this->ressourceController->telecharger();
		break;
            case 'supprimer':
                $this->ressourceController->supprimer();
                break;
            case 'restaurer':
		$this->ressourceController->restaurer();
		break;
            case 'supprimer_definitivement':
            	$this->ressourceController->supprimerDefinitivement();
            	break;
            case 'mes_ressources':
                $this->ressourceController->listeUtilisateur();
                break;
            case 'corbeille':
            	$this->ressourceController->listeUtilisateur(true);
                break;
            case 'favori':
                $this->ressourceController->basculerFavori();
                break;
            case 'mes_favoris':
                $this->ressourceController->mesFavoris();
                break;
            default:
                $this->ressourceController->liste();
                break;
        }
    }
}
