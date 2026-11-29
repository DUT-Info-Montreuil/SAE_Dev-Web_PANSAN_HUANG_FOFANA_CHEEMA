<?php

require_once __DIR__ . '/../Model/RessourceRepository.php';
require_once __DIR__ . '/../View/RessourceView.php';

class RessourceController {
    public function __construct(private RessourceRepository $ressourceRepository, private RessourceView $ressourceView) {}

    public function rechercher() : void {
        $titre = filter_input(INPUT_GET, 'titre');

        if ($titre === null || !$titre) {
            http_response_code(400);
            die('Erreur : des informations n\'ont pas été envoyées.');
        }

        $this->ressourceView->afficherRessourceRecherchee($this->ressourceRepository->findByTitre($titre), $titre);
    }
}