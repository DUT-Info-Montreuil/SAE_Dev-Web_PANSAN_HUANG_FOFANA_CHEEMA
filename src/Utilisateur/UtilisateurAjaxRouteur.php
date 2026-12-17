<?php

class UtilisateurAjaxRouteur {
    private UtilisateurAjaxController $utilisateurController;

    public function __construct(UtilisateurAjaxController $utilisateurController) {
        $this->utilisateurController = $utilisateurController;
    }
    
    public function router(): void {
        $module = $_POST['module'] ?? '';
        $action = $_POST['action'] ?? '';

        if ($module !== 'utilisateur') {
            Json::repondre([
                'erreur' => 'Module inconnu.'
            ], 404);
        }

        switch ($action) {

            case 'connexion':
                $this->utilisateurController->connecter();
                break;

            default:
                Json::repondre([
                    'erreur' => 'Action inconnue.'
                ], 404);
                break;
        }
    }
}
