<?php

require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../Model/DossierRepository.php';
require_once __DIR__ . '/../../Ressource/Model/RessourceRepository.php';
require_once __DIR__ . '/../View/DossierView.php';

class DossierController {

    private DossierRepository $dossierRepository;
    private RessourceRepository $ressourceRepository;
    private DossierView $dossierView;

    public function __construct(DossierRepository $dossierRepository, RessourceRepository $ressourceRepository, DossierView $dossierView) {
        $this->dossierRepository = $dossierRepository;
        $this->ressourceRepository = $ressourceRepository;
        $this->dossierView = $dossierView;
    }

    private function exigerConnecte() : int {
        $idUtilisateur = filter_var($_SESSION['id_utilisateur'] ?? null, FILTER_VALIDATE_INT);

        if ($idUtilisateur === false) {
            header('Location: index.php?module=utilisateur&route=formulaire_connexion');
            exit();
        }
        return $idUtilisateur;
    }

    private function dossierAutorise(int $idDossier, int $idUtilisateur) : Dossier {
        $dossier = $this->dossierRepository->findById($idDossier);

        if ($dossier === null) {
            http_response_code(404);
            die('Erreur : dossier introuvable.');
        }

        if ($dossier->getIdUtilisateur() !== $idUtilisateur) {
            http_response_code(403);
            die('Erreur : vous n\'avez pas accès à ce dossier.');
        }

        return $dossier;
    }

    private function redirigerVers(?int $idDossier) : void {
        $url = 'index.php?module=dossier&route=mes_dossiers';
        if ($idDossier !== null) {
            $url .= '&id=' . $idDossier;
        }
        header('Location: ' . $url);
        exit();
    }

    public function liste() : void {
        $idUtilisateur = $this->exigerConnecte();

        $dossier = null;
        $idDossier = null;

        if (isset($_GET['id'])) {
            $idDossier = filter_var($_GET['id'], FILTER_VALIDATE_INT);

            if ($idDossier === false || $idDossier <= 0) {
                http_response_code(400);
                die('Erreur : identifiant de dossier invalide.');
            }

            $dossier = $this->dossierAutorise($idDossier, $idUtilisateur);
        }

        $sousDossiers = $this->dossierRepository->findEnfants($idUtilisateur, $idDossier);
        $ressources = $this->ressourceRepository->findByDossier($idUtilisateur, $idDossier);

        $this->dossierView->afficherDossier($dossier, $sousDossiers, $ressources);
    }

    public function ajouter() : void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Erreur : accès à la page refusé.');
        }

        $idUtilisateur = $this->exigerConnecte();

        if (!Csrf::verifier($_POST['csrf'] ?? null)) {
            http_response_code(403);
            die('Erreur : Jeton CSRF invalide.');
        }

        $nom = $_POST['nom'] ?? null;

        if (!is_string($nom)) {
            http_response_code(400);
            die('Erreur : les informations envoyées sont erronées.');
        }

        $nom = trim($nom);

        if ($nom === '' || mb_strlen($nom) > 50) {
            http_response_code(400);
            die('Erreur : le nom du dossier est obligatoire (50 caractères maximum).');
        }

        $idParent = null;
        $parentPost = $_POST['id_parent'] ?? '';

        if ($parentPost !== '') {
            $idParent = filter_var($parentPost, FILTER_VALIDATE_INT);

            if ($idParent === false || $idParent <= 0) {
                http_response_code(400);
                die('Erreur : dossier parent invalide.');
            }

            $this->dossierAutorise($idParent, $idUtilisateur);
        }

        try {
            $this->dossierRepository->ajouter(Dossier::fromFormulaire($nom, $idUtilisateur, $idParent));
        } catch (PDOException $e) {
            http_response_code(500);
            die('Erreur : impossible de créer le dossier.');
        }

        $this->redirigerVers($idParent);
    }

    public function supprimer() : void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Erreur : accès à la page refusé.');
        }

        $idUtilisateur = $this->exigerConnecte();

        if (!Csrf::verifier($_POST['csrf'] ?? null)) {
            http_response_code(403);
            die('Erreur : Jeton CSRF invalide.');
        }

        $idDossier = filter_var($_POST['id_dossier'] ?? null, FILTER_VALIDATE_INT);

        if ($idDossier === false || $idDossier <= 0) {
            http_response_code(400);
            die('Erreur : identifiant de dossier invalide.');
        }

        $dossier = $this->dossierAutorise($idDossier, $idUtilisateur);

        try {
            $this->dossierRepository->supprimer($idDossier);
        } catch (PDOException $e) {
            http_response_code(500);
            die('Erreur : impossible de supprimer le dossier.');
        }

        $this->redirigerVers($dossier->getIdParent());
    }
}