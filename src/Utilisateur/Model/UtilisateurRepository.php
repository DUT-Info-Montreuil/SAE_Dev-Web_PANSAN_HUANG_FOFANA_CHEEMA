<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Utilisateur.php';

class UtilisateurRepository extends BDD {
    public function findById(int $id) : ?Utilisateur {
        $sql = 'SELECT * FROM utilisateur WHERE id_utilisateur = :id_utilisateur';
        $requete = self::$pdo->prepare($sql);
        $requete->execute([
            'id_utilisateur' => $id,
        ]);
        
        $ligne = $requete->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : Utilisateur::fromLigne($ligne);
    }

    public function findByEmail(string $email) : ?Utilisateur {
        $sql = 'SELECT * FROM utilisateur WHERE email = :email';
        $requete = self::$pdo->prepare($sql);
        $requete->execute([
            'email' => $email,
        ]);

        $ligne = $requete->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : Utilisateur::fromLigne($ligne);
    }

}