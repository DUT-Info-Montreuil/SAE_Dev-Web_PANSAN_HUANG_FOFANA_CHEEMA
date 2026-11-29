<?php
require_once __DIR__ . '/../src/Utilisateur/Model/Utilisateur.php';
require_once __DIR__ . '/../src/Utilisateur/Model/UtilisateurRepository.php';
require_once __DIR__ . '/../src/Utilisateur/View/UtilisateurView.php';
require_once __DIR__ . '/../src/Utilisateur/Controller/UtilisateurController.php';
require_once __DIR__ . '/../src/Utilisateur/UtilisateurRouteur.php';

$valModule = isset($_GET["module"]) ? $_GET["module"] : "utilisateur";

if ($valModule === "utilisateur") {
	$utilisateurRep = new UtilisateurRepository();
	$utilisateurVue = new UtilisateurView();
	$utilisateurControleur = new UtilisateurController($utilisateurRep,$utilisateurVue);
	$UtilisateurRouteur = new UtilisateurRouteur($utilisateurControleur);
	$UtilisateurRouteur->router();
} 
