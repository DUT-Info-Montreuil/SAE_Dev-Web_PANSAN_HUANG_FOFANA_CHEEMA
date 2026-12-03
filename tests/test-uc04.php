<?php
require_once __DIR__ . '/../src/Ressource/Model/RessourceRepository.php';

$repo = new RessourceRepository();

echo "=== Utilisateur 1 (doit avoir des ressources) ===\n";
var_dump($repo->findByUtilisateur(1));

echo "=== Utilisateur 999 (n'existe pas : liste vide) ===\n";
var_dump($repo->findByUtilisateur(999));