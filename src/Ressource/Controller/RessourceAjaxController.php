<?php

require_once __DIR__ . '/../../Commun/Json.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../Model/FavoriRepository.php';

class RessourceAjaxController
{
    private FavoriRepository $favoriRepository;

    public function __construct(FavoriRepository $favoriRepository)
    {
        $this->favoriRepository = $favoriRepository;
    }

    private function utilisateurConnecte(): int
    {
        $idUtilisateur = $_SESSION['id_utilisateur'] ?? null;

        if (!is_numeric($idUtilisateur) || (int) $idUtilisateur <= 0) {
            Json::repondre(['erreur' => 'Vous devez être connecté'], 401);
        }

        return (int) $idUtilisateur;
    }

    public function etat(): void
    {
        $idUtilisateur = $this->utilisateurConnecte();

        $idRessource = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$idRessource || $idRessource <= 0) {
            Json::repondre(['erreur' => 'Identifiant de ressource invalide'], 400);
        }

        if (!$this->favoriRepository->ressourceExiste($idRessource)) {
            Json::repondre(['erreur' => 'Ressource introuvable'], 404);
        }

        $estFavori = $this->favoriRepository->estFavori(
            $idUtilisateur,
            $idRessource
        );

        Json::repondre([
            'succes' => true,
            'favori' => $estFavori
        ]);
    }

    public function basculer(): void
    {
        $idUtilisateur = $this->utilisateurConnecte();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Json::repondre(['erreur' => 'Méthode non autorisée'], 405);
        }

        if (!Csrf::verifier($_POST['csrf'] ?? null)) {
            Json::repondre(['erreur' => 'Jeton CSRF invalide'], 403);
        }

        $idRessource = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$idRessource || $idRessource <= 0) {
            Json::repondre(['erreur' => 'Identifiant de ressource invalide'], 400);
        }

        if (!$this->favoriRepository->ressourceExiste($idRessource)) {
            Json::repondre(['erreur' => 'Ressource introuvable'], 404);
        }

        $estFavori = $this->favoriRepository->estFavori(
            $idUtilisateur,
            $idRessource
        );

        if ($estFavori) {
            $this->favoriRepository->supprimer($idUtilisateur, $idRessource);
            $nouvelEtat = false;
        } else {
            $this->favoriRepository->ajouter($idUtilisateur, $idRessource);
            $nouvelEtat = true;
        }

        Json::repondre([
            'succes' => true,
            'favori' => $nouvelEtat
        ]);
    }
}
