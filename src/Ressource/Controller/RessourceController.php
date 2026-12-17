<?php
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../Model/RessourceRepository.php';
require_once __DIR__ . '/../../Dossier/Model/DossierRepository.php';
require_once __DIR__ . '/../../Utilisateur/Model/UtilisateurRepository.php';
require_once __DIR__ . '/../View/RessourceView.php';

class RessourceController {

    private RessourceRepository $ressourceRepository;
    private RessourceView $ressourceView;
    private UtilisateurRepository $utilisateurRepository;
    private DossierRepository $dossierRepository;
    public function __construct(RessourceRepository $ressourceRepository, RessourceView $ressourceView, UtilisateurRepository $utilisateurRepository, DossierRepository $dossierRepository) {
        $this->ressourceRepository = $ressourceRepository;
        $this->ressourceView = $ressourceView;
        $this->utilisateurRepository = $utilisateurRepository;
        $this->dossierRepository = $dossierRepository;
    }

    private function exigerConnecte() : int {
        $idUtilisateur = filter_var($_SESSION['id_utilisateur'] ?? null, FILTER_VALIDATE_INT);

        if ($idUtilisateur === false) {
            header('Location: index.php?module=utilisateur&route=formulaire_connexion');
            exit();
        }
        return $idUtilisateur;
    }
    
    public function telecharger(): void {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        http_response_code(400);
        die('ERREUR : Identifiant invalide.');
    }

    $ressource = $this->ressourceRepository->findById($id);

    if ($ressource === null) {
        http_response_code(404);
        die('ERREUR : Ressource introuvable.');
    }

    $contenu = $ressource->getContenu();

    $nomFichier = $ressource->getTitre();
    $nomFichier = preg_replace('/[^a-zA-Z0-9_-]/', '_', $nomFichier);

    $extension = $this->ressourceRepository->findExtensionById($id);
    
    if ($extension === null) {
    	$extension = 'txt';
    }
    
    $nomFichier .= '.' . $extension;

    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nomFichier . '"');
    header('Content-Length: ' . strlen($contenu));

    echo $contenu;
    exit();
    }

    public function formulaireAjout() : void {
        $idUtilisateur = $this->exigerConnecte();

        $langages = $this->ressourceRepository->findLangages();
        $succes = ($_GET['succes'] ?? null) === '1';

        $dossiers = $this->dossierRepository->findByUtilisateur($idUtilisateur);
        $idDossierChoisi = filter_var($_GET['id_dossier'] ?? null, FILTER_VALIDATE_INT);

        $this->ressourceView->afficherFormulaireAjout(
            $langages,
            $succes,
            $dossiers,
            $idDossierChoisi === false ? null : $idDossierChoisi
        );
    }

    public function listeUtilisateur(bool $corbeille = false) : void {
        $idUtilisateur = $this->exigerConnecte();
        $ressources = $this->ressourceRepository->findByUtilisateur($idUtilisateur,$corbeille);
        $this->ressourceView->afficherListe($ressources, true);
    }
    
    public function listeCorbeilleUtilisateur() : void {
    	$idUtilisateur = $this->exigerConnecte();
    	$ressources = $this->ressourceRepository->findByUtilisateur($idUtilisateur,true);
        $this->ressourceView->afficherListe($ressources, true);
    }

    public function liste() : void {
    $idUtilisateur = filter_var($_SESSION['id_utilisateur'] ?? null, FILTER_VALIDATE_INT);
    $favoris = $idUtilisateur !== false
        ? $this->ressourceRepository->findIdsFavorisByUtilisateur($idUtilisateur)
        : [];

    $this->ressourceView->afficherListe($this->ressourceRepository->findAll(), false, 'Liste des ressources', $favoris);
}

    public function ajouter() : void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Erreur : accès à la page refusée.');
        }

        $idUtilisateur = $this->exigerConnecte();

        if (!Csrf::verifier($_POST['csrf'] ?? null)) {
            http_response_code(403);
            die('Erreur : Jeton CSRF invalide.');
        }

        $titre = $_POST['titre'] ?? null;
        $description = $_POST['description'] ?? null;
        $contenu = $_POST['contenu'] ?? null;
        $idLangage = filter_var($_POST['id_langage'] ?? null, FILTER_VALIDATE_INT);

        if (!is_string($titre) || !is_string($description) || !is_string($contenu) || $idLangage === false) {
            http_response_code(400);
            die('Erreur : les informations envoyées sont erronées.');
        }

        $titre = trim($titre);
        $description = trim($description);

        if ($titre === '' || mb_strlen($titre) > 50 || $description === '' || trim($contenu) === '') {
            http_response_code(400);
            die('Erreur : le titre (50 caractères maximum), la description et le code sont obligatoires.');
        }

        $langages = $this->ressourceRepository->findLangages();

        if (!isset($langages[$idLangage])) {
            http_response_code(400);
            die('Erreur : le langage choisi n\'existe pas.');
        }

        $idDossier = null;
        $dossierPost = $_POST['id_dossier'] ?? '';

        if ($dossierPost !== '') {
            $idDossier = filter_var($dossierPost, FILTER_VALIDATE_INT);
            $dossier = $idDossier === false ? null : $this->dossierRepository->findById($idDossier);

            if ($dossier === null || $dossier->getIdUtilisateur() !== $idUtilisateur) {
                http_response_code(400);
                die('Erreur : le dossier choisi n\'existe pas.');
            }
        }

        $ressource = Ressource::fromFormulaire([
            'titre' => $titre,
            'description' => $description,
            'contenu' => $contenu,
            'id_utilisateur' => $idUtilisateur,
        ]);

try {
    $this->ressourceRepository->ajouter($ressource, $idLangage, $idDossier);
} catch (PDOException $e) {
    http_response_code(500);

    die('Erreur SQL : ' . $e->getMessage());
}

        header('Location: index.php?module=ressource&route=formulaire_ajout&succes=1');
        exit();
    }

    public function rechercher() : void {
        $module = filter_input(INPUT_GET, 'module');
        $route = filter_input(INPUT_GET, 'route');

        if ($module === null || !$module || $module !== 'ressource'
        || $route === null || !$route || $route !== 'rechercher') {
            http_response_code(403);
            die('Erreur : accès à la page refusée.');
        }

        $query = filter_input(INPUT_GET, 'query');
        if ($query === null || $query === false) {
            http_response_code(400);
            die('Erreur : aucune requête effectuée.');
        }

        $filtre = $_GET['filtre'] ?? 'tous';

        $ressource = $this->ressourceRepository->rechercher($query, $filtre);

        $this->ressourceView->afficherRecherche($ressource, $query);
    }

    public function supprimerDefinitivement() : void {
    	$ressource  = $this->recupererRessourceUtilisateur();

        try {
            $this->ressourceRepository->supprimerDefinitivement($ressource->getId());
        } catch (PDOException $e) {
            http_response_code(500);
            die('Erreur : impossible de supprimer la ressource.');
        }

        header('Location: index.php?module=ressource&route=liste');
        exit();
    }
    
    public function supprimer() : void {
	$ressource  = $this->recupererRessourceUtilisateur();
	if ($ressource->getDateSuppression() !== null) {
       		http_response_code(400);
        	die('Cette ressource est déjà dans la corbeille.');
	}
    	$this->ressourceRepository->supprimer($ressource->getId());
    	header('Location: index.php?module=ressource&route=liste');
    	exit();
    }
    
    
	private function recupererRessourceUtilisateur(): Ressource {
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			http_response_code(405);
			die('Erreur : accès à la page refusé.');
		}

		$idUtilisateur = $this->exigerConnecte();

		if (!Csrf::verifier($_POST['csrf'] ?? null)) {
			http_response_code(403);
   	         die('Erreur : Jeton CSRF invalide.');
   	     }

		$idRessource = filter_var($_POST['id_ressource'] ?? null,FILTER_VALIDATE_INT);

		if ($idRessource === false || $idRessource === null) {
			http_response_code(400);
			die('Identifiant invalide.');
		}

		$ressource = $this->ressourceRepository->findById($idRessource);

		if ($ressource === null) {
			http_response_code(404);
		    	die('Erreur : Ressource introuvable.');
		}

		if ($ressource->getIdUtilisateur() !== $idUtilisateur) {
			http_response_code(403);
			die('Erreur : Vous n\'avez pas le droit de supprimer cette ressource.');
		}

		return $ressource;
	}
	
	public function restaurer(): void {
		$ressource = $this->recupererRessourceUtilisateur();

		if ($ressource->getDateSuppression() === null) {
			http_response_code(400);
			die('Cette ressource n\'est pas dans la corbeille.');
		}
		
		$this->ressourceRepository->restaurer($ressource->getId());
		header('Location: index.php?module=ressource&route=corbeille');
		exit();
	}

    public function basculerFavori() : void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Erreur : accès à la page refusée.');
        }

        $idUtilisateur = $this->exigerConnecte();

        if (!Csrf::verifier($_POST['csrf'] ?? null)) {
            http_response_code(403);
            die('Erreur : Jeton CSRF invalide.');
        }

        $idRessource = (int) ($_POST['id_ressource'] ?? 0);
        $action = $_POST['action'] ?? '';

        if ($action === 'ajouter') {
            $this->ressourceRepository->ajouterFavori($idUtilisateur, $idRessource);
        } elseif ($action === 'retirer') {
            $this->ressourceRepository->retirerFavori($idUtilisateur, $idRessource);
        }

        header('Location: index.php?' . ($_POST['retour'] ?? 'module=ressource'));
        exit;
    }

    public function mesFavoris() : void {
    $idUtilisateur = $this->exigerConnecte();
    $ressources = $this->ressourceRepository->findFavorisByUtilisateur($idUtilisateur);

    $favoris = array_map(fn($ressource) => (int) $ressource->getId(), $ressources);

    $this->ressourceView->afficherListe($ressources, false, 'Mes favoris', $favoris);
}



}
