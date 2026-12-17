<?php
require_once __DIR__ . '/../../Commun/Json.php';

class UtilisateurAjaxController {

    public function __construct(private UtilisateurRepository $utilisateurRepository) {}

    public function connecter(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Json::repondre([
                'erreur' => 'Méthode non autorisée.'
            ], 404);
        }

        if (!Csrf::verifier($_POST['csrf']) ?? null) {
            Json::repondre([
                'erreur' => 'Jeton CSRF invalide.'
            ], 403);
        }

	$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
	$mdp = filter_input(INPUT_POST, 'mdp');

        if ($email === null || !$email
		|| $mdp === null || !$mdp) {
            Json::repondre([
                'erreur' => 'Veuillez remplir correctement les champs.'
            ], 400);
        }

        $utilisateur = $this->utilisateurRepository->findByEmail($email);

        if ($utilisateur === null || !password_verify($mdp, $utilisateur->getMdpHashe())) {
            Json::repondre([
                'erreur' => 'Adresse e-mail ou mot de passe incorrect.'
            ], 401);
        }

        session_regenerate_id(true);
        $_SESSION['id_utilisateur'] = $utilisateur->getId();

        Json::repondre([
            'redirection' => 'index.php'
        ]);
    }
}
