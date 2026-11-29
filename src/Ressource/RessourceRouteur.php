<?php 

require_once __DIR__ . '/Controller/RessourceController.php';

class RessourceRouteur {
    public function __construct(private RessourceController $ressourceController) {}

    public function router() : void {
        $route = $_GET['route'] ?? 'liste';

        switch ($route) {
            case 'rechercher':
                $this->ressourceController->rechercher();
                break;
            case 'liste':
                echo 'test';
                $this->ressourceController->liste();
                break;
        }
    }
}

