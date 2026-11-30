<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Ressource.php';

class RessourceRepository extends BDD {

    public function findLangages() : array {
        $requete = self::$pdo->query('SELECT id_langage, libelle FROM langage ORDER BY libelle');
        $langages = [];
        while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
            $langages[(int) $ligne['id_langage']] = $ligne['libelle'];
        }
        return $langages;
    }

    public function ajouter(Ressource $ressource, int $idLangage) : int {
        $requete = self::$pdo->prepare(
            'INSERT INTO ressource (titre, description, contenu, id_utilisateur) 
                    VALUES (:titre, :description, :contenu, :id_utilisateur)'
        );
        $requete->execute([
            'titre' => $ressource->getTitre(),
            'description' => $ressource->getDescription(),
            'contenu' => $ressource->getContenu(),
            'id_utilisateur' => $ressource->getIdUtilisateur(),
        ]);
        $idRessource = (int) self::$pdo->lastInsertId('ressource_id_ressource_seq');

        try {
            $requete = self::$pdo->prepare(
                'INSERT INTO ressource_language (id_ressource, id_langage)
                        VALUES (:id_ressource, :id_langage)'
            );
            $requete->execute([
                'id_ressource' => $idRessource,
                'id_langage' => $idLangage,
            ]);
        } catch (PDOException $e) {
            $requete = self::$pdo->prepare('DELETE FROM ressource WHERE id_ressource = :id_ressource');
            $requete->execute(['id_ressource' => $idRessource]);
            throw $e;
        }

        return $idRessource;
    }

    public function findByUtilisateur(int $idUtilisateur) : array{
        $requete = self::$pdo->prepare("SELECT * FROM ressource WHERE id_utilisateur = :idUtilisateur  
        ORDER BY id_ressource DESC ");
        $requete->execute([
            'idUtilisateur' => $idUtilisateur,
        ]);
        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);
        $ressources = [];

        foreach($lignes as $ligne){
            $ressources[] = Ressource::fromLigne($ligne);
        
        }
        return $ressources;
    }
}