<?php

require_once __DIR__ . '/../../Commun/BDD.php';

class FavoriRepository extends BDD
{
    public function estFavori(int $idUtilisateur, int $idRessource): bool
    {
        $sql = 'SELECT 1
                FROM ajouter_favoris
                WHERE id_utilisateur = :idUtilisateur
                AND id_ressource = :idRessource';

        $requete = self::$pdo->prepare($sql);
        $requete->execute([
            'idUtilisateur' => $idUtilisateur,
            'idRessource' => $idRessource
        ]);

        return $requete->fetchColumn() !== false;
    }

    public function ressourceExiste(int $idRessource): bool
    {
        $sql = 'SELECT 1
                FROM ressource
                WHERE id_ressource = :idRessource';

        $requete = self::$pdo->prepare($sql);
        $requete->execute(['idRessource' => $idRessource]);

        return $requete->fetchColumn() !== false;
    }

    public function ajouter(int $idUtilisateur, int $idRessource): void
    {
        $sql = 'INSERT INTO ajouter_favoris
                (id_utilisateur, id_ressource)
                VALUES (:idUtilisateur, :idRessource)';

        $requete = self::$pdo->prepare($sql);
        $requete->execute([
            'idUtilisateur' => $idUtilisateur,
            'idRessource' => $idRessource
        ]);
    }

    public function supprimer(int $idUtilisateur, int $idRessource): void
    {
        $sql = 'DELETE FROM ajouter_favoris
                WHERE id_utilisateur = :idUtilisateur
                AND id_ressource = :idRessource';

        $requete = self::$pdo->prepare($sql);
        $requete->execute([
            'idUtilisateur' => $idUtilisateur,
            'idRessource' => $idRessource
        ]);
    }
}
