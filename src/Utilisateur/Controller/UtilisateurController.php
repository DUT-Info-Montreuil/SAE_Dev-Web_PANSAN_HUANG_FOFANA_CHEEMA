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

		$erreurs = [];

		if ($email === null || !$email
		|| $mdp === null || !$mdp) {
		    $erreurs['connexion'] = "Veuillez remplir tous les champs.";
		}
		else {
			$utilisateur = $this->utilisateurRepository->findByEmail($email);

			if ($utilisateur === null || !password_verify($mdp, $utilisateur->getMdpHashe())) {
		 	  $erreurs['connexion'] = "L'adresse e-mail ou le mot de passe est incorrect.";
			}
			else {
				session_regenerate_id(true);
	
				$_SESSION['id_utilisateur'] = $utilisateur->getId();
				$contexte = [
       		 	'connecte' => isset($_SESSION['id_utilisateur']),
      			 'nom' => '',
    			];
				header('Location: index.php');
				exit();
			}
		}
		
		if (!empty($erreurs)) {
  		 	$contexte = [
       		 	'connecte' => isset($_SESSION['id_utilisateur']),
      			 'nom' => '',
        	 	'erreurs' => $erreurs
    			];
    			$this->utilisateurView->afficherFormulaireConnexion($contexte);
		}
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
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $nomUtilisateur = trim($_POST['nomUtilisateur'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $mdp = trim($_POST['mdp'] ?? '');
            $mdpVerif = trim($_POST['mdpVerif'] ?? '');
    	
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
				http_response_code(404);
				die('Erreur : accès à la page refusée.');
			}

            if (!Csrf::verifier($_POST['csrf'] ?? null)) {
				http_response_code(403);
				die('Erreur : Jeton CSRF invalide.');
			}
			
			$erreurs = [];

			if ($nom === '') {
			    $erreurs['nom'] = "Le nom est obligatoire.";
			}
			
			if ($prenom === '') {
				$erreurs['prenom'] = "Le prénom est obligatoire.";
			}
			
			if ($nomUtilisateur === '') {
				$erreurs['nomUtilisateur'] = "Le nom d'utilisateur est obligatoire.";
			}
			
			elseif ($this->utilisateurRepository->nomUtilisateurExisteDeja($nomUtilisateur)) {
				$erreurs['nomUtilisateur'] = "Le nom d'utilisateur existe déjà, veuillez vous connecter.";
			}
			
			if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
				$erreurs['email'] = "Veuillez saisir une adresse e-mail valide.";
			}
			
			elseif($this->utilisateurRepository->emailExisteDeja($email)) {
				$erreurs['email'] = "L'e-mail existe déjà, veuillez vous connecter.";
			}
			
			if ($mdp === '') {
				$erreurs['mdp'] = "Le mot de passe est obligatoire.";
			}
			
			elseif (strlen($mdp) < 8) {
				$erreurs['mdp'] = "Le mot de passe doit contenir au moins 8 caractères.";
			}
			
			if ($mdpVerif === '') {
				$erreurs['mdpVerif'] = "La vérification du mot de passe est obligatoire.";
			}
			
			elseif ($mdp !== $mdpVerif ){
				$erreurs['mdpVerif'] = "Les mots de passe doivent être les mêmes.";
			}	 
			   	 
			if (!empty($erreurs)) {
				$contexte = [
					'connecte' => isset($_SESSION['id_utilisateur']),
					'nom' => $nom,
					'prenom' => $prenom,
					'nomUtilisateur' => $nomUtilisateur,
					'email' => $email,
					'erreurs' => $erreurs
				];
				$this->utilisateurView->afficherFormulaireInscription($contexte);
			}
			
			else {
			    $donnees = [
					'nom' => $nom,
					'prenom' => $prenom,
					'nomUtilisateur' => $nomUtilisateur,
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
}
