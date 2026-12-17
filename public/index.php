<?php

session_start();

require_once __DIR__ . '/../src/Ressource/RessourceRouteur.php';
require_once __DIR__ . '/../src/Utilisateur/Model/UtilisateurRepository.php';
require_once __DIR__ . '/../src/Utilisateur/View/UtilisateurView.php';
require_once __DIR__ . '/../src/Utilisateur/Controller/UtilisateurController.php';
require_once __DIR__ . '/../src/Utilisateur/UtilisateurRouteur.php';
require_once __DIR__ . '/../src/Ressource/RessourceRouteur.php';
require_once __DIR__ . '/../src/Dossier/DossierRouteur.php';

$module = $_GET['module'] ?? 'ressource';

switch ($module) {
    case 'utilisateur':
        $utilisateurController = new UtilisateurController(new UtilisateurRepository(), new UtilisateurView());
        $routeur = new UtilisateurRouteur($utilisateurController);
        break;
    case 'dossier':
        $dossierController = new DossierController(new DossierRepository(), new RessourceRepository(), new DossierView());
        $routeur = new DossierRouteur($dossierController);
        break;
    default:
        $ressourceController = new RessourceController(new RessourceRepository(), new RessourceView(), new UtilisateurRepository(), new DossierRepository());
        $routeur = new RessourceRouteur($ressourceController);
        break;
}

$routeur->router();
