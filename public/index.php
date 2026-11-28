<?php

require_once __DIR__ . '/../src/Utilisateur/Model/Utilisateur.php';
require_once __DIR__ . '/../src/Utilisateur/Model/UtilisateurRepository.php';
require_once __DIR__ . '/../src/Utilisateur/View/UtilisateurView.php';
require_once __DIR__ . '/../src/Utilisateur/Controller/UtilisateurController.php';
require_once __DIR__ . '/../src/Utilisateur/UtilisateurRouteur.php';

session_start();

$utilisateurRep = new UtilisateurRepository();
$utilisateurView = new UtilisateurView();
$utilisateurController = new UtilisateurController($utilisateurRep, $utilisateurView);
$utilisateurRouter = new UtilisateurRouteur($utilisateurController);

$utilisateurRouter->router();