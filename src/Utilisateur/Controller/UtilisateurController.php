<?php

class UtilisateurController {
    public function __construct(private UtilisateurRepository $utilisateurRepository, private UtilisateurView $utilisateurView) {}

    public function formulaireConnexion() : void {
        $this->utilisateurView->afficherFormulaireConnexion();
    }

    public function connecter() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(404);
            die('Erreur : accès à la page refusée.');
        }

        if (!Csrf::verifier($_POST['csrf']) ?? null) {
            http_response_code(403);
            die('Erreur : Jeton CSRF invalide.');
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $mdp = filter_input(INPUT_POST, 'mdp');

        if ($email === null || !$email
        || $mdp === null || !$mdp) {
            http_response_code(400);
            die('Erreur : les informations envoyées sont erronées.');
        }

        
        $utilisateur = $this->utilisateurRepository->findByEmail($email);

        if ($utilisateur === null || !password_verify($mdp, $utilisateur->getMdpHashe())) {
            http_response_code(400);
            die('Erreur : les informations ne correspondent pas.');
        }

        session_regenerate_id(true);

        $_SESSION['id_utilisateur'] = $utilisateur->getId();

        header('Location: index.php');
    }

    public function deconnecter() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(404);
            die('Erreur : accès à la page refusée.');
        }

        if (!Csrf::verifier($_POST['csrf']) ?? null) {
            http_response_code(403);
            die('Erreur : Jeton CSRF invalide.');
        } 
        
        session_unset();

        session_destroy();

        header('Location: index.php?module=utilisateur&route=formulaire_connexion');

    }
}