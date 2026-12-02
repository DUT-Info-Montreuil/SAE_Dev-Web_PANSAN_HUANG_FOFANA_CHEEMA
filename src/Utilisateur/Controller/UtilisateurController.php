<?php

class UtilisateurController {
    public function __construct(private UtilisateurRepository $utilisateurRepository, private UtilisateurView $utilisateurView) {}

        public function formulaireConnexion() : void {
		$connecte = false;
		$nom = '';

		if (isset($_SESSION['id_utilisateur'])) {
		    $connecte = true;
		    $utilisateur = $this->utilisateurRepository->findById($_SESSION['id_utilisateur']);
		    $nom = $utilisateur->getNom();
		}


		$contexte = [
		    'connecte' => $connecte,
		    'nom' => $nom,
		];
		
		$this->utilisateurView->afficherFormulaireConnexion($contexte);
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
		exit();
        }

        public function deconnecter() {
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
		    http_response_code(404);
		    die('Erreur : accès à la page refusée.');
		}

		if (!Csrf::verifier($_POST['csrf'] ?? null)) {
		    http_response_code(403);
		    die('Erreur : Jeton CSRF invalide.');
		} 
		
		session_unset();

		session_destroy();

		header('Location: index.php?module=utilisateur&route=formulaire_connexion');
		exit();

        }
    
        public function formulaireInscription(): void {
                $contexte = ['connecte' => isset($_SESSION['id_utilisateur']), 'nom' => ''];
                $this->utilisateurView->afficherFormulaireInscription($contexte);
        }
    
        public function inscrire() : void {
                $nom = $_POST['nom'] ?? '';
    	        $prenom = $_POST['prenom'] ?? '';
    	        $email = $_POST['email'] ?? '';
    	        $mdp = $_POST['mdp'] ?? '';
    	        $mdpVerif = $_POST['mdpVerif'] ?? '';
    	
    	        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			http_response_code(404);
			die('Erreur : accès à la page refusée.');
		}
		
		if (!Csrf::verifier($_POST['csrf']) ?? null) {
			http_response_code(403);
			die('Erreur : Jeton CSRF invalide.');
		}

        if ($nom === '' || $prenom === '' || $email === '' || $mdp === '' || $mdpVerif === '') {
            die('Erreur : Tous les champs sont obligatoires.');
        }
	   	 
	   	if ($mdp !== $mdpVerif) {
	    		die ('Erreur : les mots de passe doivent être les mêmes.');
	    	}
	    
		if ($this->utilisateurRepository->emailExisteDeja($email)) {
	    		die ("Erreur : L'email existe déjà, veuillez vous connecter");
	    	}
	    	
        if (strlen($mdp) < 8) {
            die("Erreur : le mot de passe doit contenir au moins 8 caractères.");
        }
	    	
	    	$donnees = [
		'nom' => $nom,
		'prenom' => $prenom,
		'email' => $email,
		'mdp' => $mdp
	   	 ];

		$utilisateur = Utilisateur::fromFormulaire($donnees);

		$id = $this->utilisateurRepository->ajouter($utilisateur);
		$utilisateur->setId($id);
		header('Location: index.php?module=utilisateur&route=formulaire_connexion');
		exit();
	    }
}
