<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Ressource.php';

class RessourceRepository extends BDD {
	
	public function findById(int $id) : ?Ressource {
		$sql = 'SELECT * FROM ressource WHERE id_ressource = :id_ressource';
		$requete = self::$pdo->prepare($sql);
		$requete->execute([
		    'id_ressource' => $id,
		]);
		
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);

		return $ligne === false ? null : Ressource::fromLigne($ligne);
    }
    
    	public function findAll() : array {
		$query = self::$pdo->query("SELECT * FROM ressource");
		$listeRessource = $query->fetchAll();
		return $listeRessource;
	}
    
    public function duppliquerRessource(int $idRessource,int $idUtilisateur) : ?int {
    	$ressourceCopiee = $this->findById($idRessource);
    	
    	if ($ressourceCopiee === null) {
    		return null;
    	}
    	
    	$requete = self::$pdo->prepare("INSERT INTO ressource(titre, description, contenu, id_utilisateur) VALUES( :titre, :description, :contenu, :id_utilisateur)");
    	$requete->execute(["titre" => $ressourceCopiee->getTitre(), "description" => $ressourceCopiee->getDescription(), "contenu" => $ressourceCopiee->getContenu(), "id_utilisateur" => $idUtilisateur]);
    	
    	return self::$pdo->lastInsertId();
    }


    public function findLangages() : array {
        $requete = self::$pdo->query('SELECT id_langage, libelle FROM langage ORDER BY libelle');
        $langages = [];
        while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
            $langages[(int) $ligne['id_langage']] = $ligne['libelle'];
        }
        return $langages;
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

}
