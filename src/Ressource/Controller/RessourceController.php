<?php

require_once __DIR__ . '/../Model/RessourceRepository.php';
require_once __DIR__ . '/../View/RessourceView.php';

class RessourceController {
    public function __construct(private RessourceRepository $ressourceRepository, private RessourceView $ressourceView) {}

    public function rechercher() : void {
        $titre = filter_input(INPUT_POST, 'titre');

        if ($titre === null || !$titre) {
            die('Aucune ressource avec le nom associé trouvé.');
        }

        $ressources = $this->ressourceRepository->findByTitre($titre);

        $this->ressourceView->afficherRessourceRecherchee($ressources, $titre);
    }

    public function liste() : void {
        $this->ressourceView->afficherListe($this->ressourceRepository->findAll());
    }
}