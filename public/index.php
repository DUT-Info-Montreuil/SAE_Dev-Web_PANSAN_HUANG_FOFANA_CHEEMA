<?php

session_start();

require_once __DIR__ . '/../src/Ressource/Model/RessourceRepository.php';
require_once __DIR__ . '/../src/Ressource/View/RessourceView.php';
require_once __DIR__ . '/../src/Ressource/Controller/RessourceController.php';
require_once __DIR__ . '/../src/Ressource/RessourceRouteur.php';

$module = $_GET['module'] ?? 'ressource';

switch ($module) {
    case 'ressource':
        $ressourceRepository = new RessourceRepository();
        $ressourceView = new RessourceView();
        $ressourceController = new RessourceController($ressourceRepository, $ressourceView);
        $ressourceRouter = new RessourceRouteur($ressourceController);

        $ressourceRouter->router();
        break;
}