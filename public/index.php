<?php

session_start();

require_once __DIR__ . '/../src/Ressource/RessourceRouteur.php';
require_once __DIR__ . '/../src/Utilisateur/Model/UtilisateurRepository.php';
require_once __DIR__ . '/../src/Utilisateur/View/UtilisateurView.php';
require_once __DIR__ . '/../src/Utilisateur/Controller/UtilisateurController.php';
require_once __DIR__ . '/../src/Utilisateur/UtilisateurRouteur.php';

$module = $_GET['module'] ?? 'ressource';

if ($module === 'ressource') {
    $ressourceController = new RessourceController(new RessourceRepository(), new RessourceView(), new UtilisateurRepository());
    $routeur = new RessourceRouteur($ressourceController);
} elseif ($module === 'utilisateur') {
    $utilisateurController = new UtilisateurController(new UtilisateurRepository(), new UtilisateurView());
    $routeur = new UtilisateurRouteur($utilisateurController);
} else {
    http_response_code(404);
    die('Erreur : module inconnu.');
}

$routeur->router();
