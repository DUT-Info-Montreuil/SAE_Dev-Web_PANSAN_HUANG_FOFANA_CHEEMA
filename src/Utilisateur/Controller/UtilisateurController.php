
<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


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
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	public function formulaireMotDePasseOublie(): void {
    $contexte = [
        'connecte' => isset($_SESSION['id_utilisateur']),
        'nom' => ''
    ];

    $this->utilisateurView->afficherFormulaireMotDePasseOublie($contexte);
}
	

public function envoyerLienReinitialisation(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(404);
        die('Erreur : accès à la page refusée.');
    }

    if (!Csrf::verifier($_POST['csrf'] ?? null)) {
        http_response_code(403);
        die('Erreur : Jeton CSRF invalide.');
    }

    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "Veuillez saisir une adresse e-mail valide.";

        $this->utilisateurView->afficherFormulaireMotDePasseOublie([
            'connecte' => false,
            'nom' => '',
            'erreurs' => $erreurs
        ]);

        return;
    }

    $utilisateur = $this->utilisateurRepository->findByEmail($email);
    
    if ($utilisateur !== null) {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        $dateExpiration = gmdate(
            'Y-m-d H:i:s',
            time() + 1800
        );

        $this->utilisateurRepository->enregistrerTokenReinitialisation(
            $utilisateur->getId(),
            $tokenHash,
            $dateExpiration
        );

        $this->envoyerEmailReinitialisation($email, $token);
    }

    $this->utilisateurView->afficherFormulaireMotDePasseOublie([
        'connecte' => false,
        'nom' => '',
        'message' => 'Si cette adresse correspond à un compte, un email de récupération va être envoyé.'
    ]);
}

private function envoyerEmailReinitialisation(
    string $email,
    string $token
): void {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'codeshelfofficial@gmail.com';
        $mail->Password = 'fekm dpfc qhot wamz ';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->CharSet = 'UTF-8';

        $mail->setFrom(
            'codeshelfofficial@gmail.com',
            'CodeShelf'
        );

        $mail->addAddress($email);

        $lien = 'http://localhost/~cheema/sae2/SAE_Dev-Web_PANSAN_HUANG_FOFANA_CHEEMA/public/index.php?module=utilisateur&route=formulaire_reinitialisation&token='
    . urlencode($token);

        $mail->isHTML(true);
        $mail->Subject = 'Réinitialisation de votre mot de passe - CodeShelf';

        $mail->Body = '
            <h2>Réinitialisation de votre mot de passe</h2>
            <p>Vous avez demandé à réinitialiser votre mot de passe.</p>
            <p>Cliquez sur le lien suivant pour en choisir un nouveau :</p>
            <a href="' . htmlspecialchars($lien, ENT_QUOTES, 'UTF-8') . '">
                Réinitialiser mon mot de passe
            </a>
            <p>Ce lien est valable pendant 30 minutes.</p>
            <p>Si vous n\'êtes pas à l\'origine de cette demande, ignorez cet email.</p>
        ';

        $mail->AltBody = 'Pour réinitialiser votre mot de passe, rendez-vous ici : ' . $lien;

        $mail->send();

    } catch (Exception $e) {
        error_log('Erreur envoi email : ' . $mail->ErrorInfo);
    }
}
	
	
	public function formulaireReinitialisation(): void {
    $token = $_GET['token'] ?? '';

    $tokenHash = hash('sha256', $token);

    $demande = $this->utilisateurRepository
        ->findByTokenReinitialisation($tokenHash);

    if ($demande === null) {
        http_response_code(400);
        die('Lien invalide ou expiré.');
    }

    $this->utilisateurView->afficherFormulaireReinitialisation([
        'connecte' => false,
        'nom' => '',
        'token' => $token
    ]);
}
	
	public function reinitialiserMotDePasse(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(404);
        die('Erreur : accès à la page refusée.');
    }

    if (!Csrf::verifier($_POST['csrf'] ?? null)) {
        http_response_code(403);
        die('Erreur : Jeton CSRF invalide.');
    }

    $token = $_POST['token'] ?? '';
    $mdp = $_POST['mdp'] ?? '';
    $mdpVerif = $_POST['mdpVerif'] ?? '';

    $erreurs = [];

    if ($mdp === '') {
        $erreurs['mdp'] = 'Le mot de passe est obligatoire.';
    } elseif (strlen($mdp) < 8) {
        $erreurs['mdp'] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if ($mdpVerif === '') {
        $erreurs['mdpVerif'] = 'Veuillez confirmer votre mot de passe.';
    } elseif ($mdp !== $mdpVerif) {
        $erreurs['mdpVerif'] = 'Les mots de passe ne correspondent pas.';
    }

    if (!empty($erreurs)) {
        $this->utilisateurView->afficherFormulaireReinitialisation([
            'connecte' => false,
            'nom' => '',
            'token' => $token,
            'erreurs' => $erreurs
        ]);

        return;
    }

    $nouveauMotDePasseHash = password_hash(
        $mdp,
        PASSWORD_DEFAULT
    );

    $succes = $this->utilisateurRepository->reinitialiserMotDePasse(
        hash('sha256', $token),
        $nouveauMotDePasseHash
    );

    if (!$succes) {
        http_response_code(400);
        die('Ce lien est invalide, expiré ou a déjà été utilisé.');
    }

    header('Location: index.php?module=utilisateur&route=formulaire_connexion');
    exit();
}
	
}
