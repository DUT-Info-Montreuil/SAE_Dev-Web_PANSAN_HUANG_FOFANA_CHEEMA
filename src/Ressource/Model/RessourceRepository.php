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
    
    public function duppliquerRessource(int $idRessource,int $idUtilisateur) : ?int {
    	$ressourceCopiee = $this->findById($idRessource);
    	
    	if ($ressourceCopiee === null) {
    		return null;
    	}
    	
    	$requete = self::$pdo->prepare("INSERT INTO ressource(titre, description, contenu, id_utilisateur) VALUES( :titre, :description, :contenu, :id_utilisateur)");
    	$requete->execute(["titre" => ressourceCopiee->getTitre(), "description" => ressourceCopiee->getDescription(), "contenu" => ressourceCopiee->getContenu(), "id_utilisateur" => $idUtilisateur]);
    	
    	return self::$pdo->lastInsertId();
    }

}
