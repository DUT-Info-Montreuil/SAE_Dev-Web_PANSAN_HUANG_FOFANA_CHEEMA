<?php
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../Model/RessourceRepository.php';
require_once __DIR__ . '/../../Utilisateur/Model/UtilisateurRepository.php';
require_once __DIR__ . '/../View/RessourceView.php';

class RessourceController {

    private RessourceRepository $ressourceRepository;
    private RessourceView $ressourceView;
    private UtilisateurRepository $utilisateurRepository;
    public function __construct(RessourceRepository $ressourceRepository, RessourceView $ressourceView, UtilisateurRepository $utilisateurRepository) {
        $this->ressourceRepository = $ressourceRepository;
        $this->ressourceView = $ressourceView;
        $this->utilisateurRepository = $utilisateurRepository;
    }

    private function exigerConnecte() : int {
        $idUtilisateur = filter_var($_SESSION['id_utilisateur'] ?? null, FILTER_VALIDATE_INT);

        if ($idUtilisateur === false) {
            http_response_code(401);
            die('Erreur : vous devez être connecté.');
        }
        return $idUtilisateur;
    }

    private function contexte(int $idUtilisateur) : array {
        $utilisateur = $this->utilisateurRepository->findById($idUtilisateur);

        if ($utilisateur === null) {
            http_response_code(401);
            die('Erreur : vous devez être connecté.');
        }

        return [
            'connecte' => true,
            'nom' => $utilisateur->getNom(),
        ];
    }
    
    public function listeTouteLesRessources() : void {
    	$tab = $this->ressourceRepository->findAll();
	    $this->ressourceView->afficherListetous($tab);
    }

    public function formulaireAjout() : void {
        $idUtilisateur = $this->exigerConnecte();

        $langages = $this->ressourceRepository->findLangages();
        $succes = ($_GET['succes'] ?? null) === '1';

        $this->ressourceView->afficherFormulaireAjout($langages, $succes, $this->contexte($idUtilisateur));
    }

        public function liste() : void{
        $idUtilisateur = $this->exigerConnecte();
        $ressources = $this->ressourceRepository->findByUtilisateur($idUtilisateur);
        $this->ressourceView->afficherListe($ressources, $this->contexte($idUtilisateur));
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

        $ressource = Ressource::fromFormulaire([
            'titre' => $titre,
            'description' => $description,
            'contenu' => $contenu,
            'id_utilisateur' => $idUtilisateur,
        ]);

        try {
            $this->ressourceRepository->ajouter($ressource, $idLangage);
        } catch (PDOException $e) {
            http_response_code(500);
            die('Erreur : impossible d\'enregistrer la ressource.');
        }

        // TODO (UC06) : cette redirection vers le formulaire avec le message "Ressource enregistrée"
        // est PROVISOIRE. À REMPLACER par une redirection vers la page de détail de la ressource
        // créée (index.php?module=ressource&route=detail&id=<id retourné par ajouter()>)
        // dès que cette page existera.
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
        if ($query === null || !$query) {
            http_response_code(400);
            die('Erreur : aucune requête effectuée.');
        }

        $filtre = $_GET['filtre'] ?? null;

        if ($filtre) {
            if (!in_array($_GET['filtre'], Ressource::filtresValides())) {
                http_response_code(400);
                die('Erreur : filtre invalide.');
            }

            $ressource = $this->ressourceRepository->rechercher($query, $filtre);
        }

        else {
            $ressource = $this->ressourceRepository->rechercher($query);
        }

        $this->ressourceView->afficherRecherche($ressource, $query);
    }

}
