<?php 

require_once __DIR__ . '/Controller/RessourceController.php';

class RessourceRouteur {
    public function __construct(private RessourceController $ressourceController) {}

    public function router() : void {
        $route = $_GET['route'] ?? null;

        switch ($route) {
            case 'rechercher':
                $this->ressourceController->rechercher();
                break;
            default:
                http_response_code(404);
                die('Erreur : aucune route trouvée.');
        }
    }
}

