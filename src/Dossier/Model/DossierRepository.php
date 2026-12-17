<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Dossier.php';

class DossierRepository extends BDD {

    public function findById(int $id) : ?Dossier {
        $requete = self::$pdo->prepare('SELECT * FROM dossier WHERE id_dossier = :id_dossier');
        $requete->execute(['id_dossier' => $id]);

        $ligne = $requete->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : Dossier::fromLigne($ligne);
    }

    public function findEnfants(int $idUtilisateur, ?int $idParent) : array {
        $requete = self::$pdo->prepare(
            'SELECT * FROM dossier
             WHERE id_utilisateur = :id_utilisateur AND id_dossier_parent <=> :id_parent
             ORDER BY nom'
        );
        $requete->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_parent' => $idParent,
        ]);

        return array_map([Dossier::class, 'fromLigne'], $requete->fetchAll(PDO::FETCH_ASSOC));
    }

    public function findByUtilisateur(int $idUtilisateur) : array {
        $requete = self::$pdo->prepare('SELECT * FROM dossier WHERE id_utilisateur = :id_utilisateur ORDER BY nom');
        $requete->execute(['id_utilisateur' => $idUtilisateur]);

        return array_map([Dossier::class, 'fromLigne'], $requete->fetchAll(PDO::FETCH_ASSOC));
    }

    public function ajouter(Dossier $dossier) : int {
        $requete = self::$pdo->prepare(
            'INSERT INTO dossier (nom, date_creation, id_utilisateur, id_dossier_parent)
             VALUES (:nom, :date_creation, :id_utilisateur, :id_dossier_parent)'
        );
        $requete->execute([
            'nom' => $dossier->getNom(),
            'date_creation' => $dossier->getDateCreation()->format('Y-m-d H:i:s'),
            'id_utilisateur' => $dossier->getIdUtilisateur(),
            'id_dossier_parent' => $dossier->getIdParent(),
        ]);

        return (int) self::$pdo->lastInsertId();
    }

    public function supprimer(int $idDossier) : bool {
        $requete = self::$pdo->prepare('DELETE FROM dossier WHERE id_dossier = :id_dossier');
        return $requete->execute(['id_dossier' => $idDossier]);
    }
}