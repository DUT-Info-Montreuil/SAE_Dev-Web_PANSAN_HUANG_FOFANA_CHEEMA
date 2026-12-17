<?php

session_start();

// Classes communes
require_once __DIR__ . '/../src/Commun/BDD.php';
require_once __DIR__ . '/../src/Commun/Json.php';
require_once __DIR__ . '/../src/Commun/Csrf.php';

// Modèles
require_once __DIR__ . '/../src/Utilisateur/Model/Utilisateur.php';
require_once __DIR__ . '/../src/Utilisateur/Model/UtilisateurRepository.php';

// Contrôleur et routeur AJAX
require_once __DIR__ . '/../src/Utilisateur/Controller/UtilisateurAjaxController.php';
require_once __DIR__ . '/../src/Utilisateur/UtilisateurAjaxRouteur.php';

// Création du repository
$utilisateurRepository = new UtilisateurRepository();

// Création du contrôleur
$utilisateurAjaxController = new UtilisateurAjaxController(
    $utilisateurRepository
);

// Création du routeur
$utilisateurAjaxRouteur = new UtilisateurAjaxRouteur(
    $utilisateurAjaxController
);

// Traitement de la requête AJAX
$utilisateurAjaxRouteur->router();
