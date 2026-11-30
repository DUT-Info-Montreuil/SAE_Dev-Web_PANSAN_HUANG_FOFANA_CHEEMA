<?php

session_start();

require_once __DIR__ . '/../src/Ressource/Model/RessourceRepository.php';
require_once __DIR__ . '/../src/Ressource/View/RessourceView.php';
require_once __DIR__ . '/../src/Ressource/Controller/RessourceController.php';
require_once __DIR__ . '/../src/Ressource/RessourceRouteur.php';

    $ressourceRepository = new RessourceRepository();
    $ressourceView = new RessourceView();
    $ressourceController = new RessourceController($ressourceRepository, $ressourceView);
    $ressourceRouter = new RessourceRouteur($ressourceController);

$ressourceRouter->router();
