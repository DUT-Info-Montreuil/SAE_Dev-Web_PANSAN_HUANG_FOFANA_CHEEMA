<?php

require_once __DIR__ . '/../Commun/Csrf.php';
require_once __DIR__ . '/../Utilisateur/Model/UtilisateurRepository.php';

class Template {
    public static function afficher(string $titre, string $contenu, array $contexte = []) {

        $utilisateurConnecte = null;
        $idUtilisateur = filter_var($_SESSION['id_utilisateur'] ?? null, FILTER_VALIDATE_INT);

        if ($idUtilisateur !== false) {
            $utilisateurConnecte = (new UtilisateurRepository())->findById($idUtilisateur);
        }

        require __DIR__ . '/templates.php/page.php';
    }
}