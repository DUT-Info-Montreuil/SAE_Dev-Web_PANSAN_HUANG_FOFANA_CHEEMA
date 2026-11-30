<?php

require_once __DIR__ . '/../Model/RessourceRepository.php';
require_once __DIR__ . '/../View/RessourceView.php';

class RessourceController {
    public function __construct(private RessourceRepository $ressourceRepository, private RessourceView $ressourceView) {}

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