<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Ressource.php';

class RessourceRepository extends BDD {
	
	public function findById(int $id) : ?Ressource {
		$sql = 'SELECT r.id_ressource, r.titre, r.description, r.contenu,r.date_creation,r.date_suppression, u.id_utilisateur, u.nom, u.prenom
            FROM ressource r INNER JOIN utilisateur2 u USING(id_utilisateur) WHERE r.id_ressource = :id_ressource';
		$requete = self::$pdo->prepare($sql);
		$requete->execute([
		    'id_ressource' => $id,
		]);
		
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);

		return $ligne === false ? null : Ressource::fromLigne($ligne);
    }

  
    public function findAll() : array {
        $sql = 'SELECT r.id_ressource, r.titre, r.description, r.contenu,r.date_creation, u.id_utilisateur, u.nom, u.prenom
    FROM ressource r INNER JOIN utilisateur2 u USING(id_utilisateur) WHERE r.date_suppression IS NULL';

		$requete = self::$pdo->query($sql);

        $lignes = $requete->fetchAll();

		return array_map([Ressource::class, 'fromLigne'], $lignes);
	}
	

	public function findByUtilisateur(int $idUtilisateur, bool $supprimees = false): array {
	    $sql = 'SELECT r.id_ressource, r.titre, r.description, r.contenu,
        	r.date_creation, r.date_suppression,
        	u.id_utilisateur, u.nom, u.prenom
        	FROM ressource r
        	INNER JOIN utilisateur2 u USING(id_utilisateur)
        	WHERE r.id_utilisateur = :id_utilisateur';

	    if ($supprimees) {
		$sql .= ' AND r.date_suppression IS NOT NULL';
	    } else {
		$sql .= ' AND r.date_suppression IS NULL';
	    }

	    $requete = self::$pdo->prepare($sql);
	    $requete->execute([
		'id_utilisateur' => $idUtilisateur,
	    ]);

	    $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);
	    return array_map([Ressource::class, 'fromLigne'], $lignes);
	}
    
        public function ajouterFavori(int $idUtilisateur, int $idRessource) : void {
        $requete = self::$pdo->prepare('INSERT IGNORE INTO favori (id_utilisateur, id_ressource)
            VALUES (:id_utilisateur, :id_ressource)');
        $requete->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_ressource' => $idRessource,
        ]);
    }

    public function retirerFavori(int $idUtilisateur, int $idRessource) : void {
        $requete = self::$pdo->prepare('DELETE FROM favori
            WHERE id_utilisateur = :id_utilisateur AND id_ressource = :id_ressource');
        $requete->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_ressource' => $idRessource,
        ]);
    }

    public function findFavorisByUtilisateur(int $idUtilisateur) : array {
        $requete = self::$pdo->prepare('SELECT r.id_ressource, r.titre, r.description, r.contenu, r.date_creation,
                u.id_utilisateur, u.nom, u.prenom
            FROM favori f
            INNER JOIN ressource r ON r.id_ressource = f.id_ressource
            INNER JOIN utilisateur2 u ON u.id_utilisateur = r.id_utilisateur
            WHERE f.id_utilisateur = :id_utilisateur AND r.date_suppression IS NULL');
        $requete->execute([
            'id_utilisateur' => $idUtilisateur,
        ]);

        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

        return array_map([Ressource::class, 'fromLigne'], $lignes);
    }
    
    public function findIdsFavorisByUtilisateur(int $idUtilisateur) : array {
    $requete = self::$pdo->prepare('SELECT id_ressource FROM favori WHERE id_utilisateur = :id_utilisateur');
    $requete->execute([
        'id_utilisateur' => $idUtilisateur,
    ]);

    return array_map('intval', $requete->fetchAll(PDO::FETCH_COLUMN));
}
    
    
    public function findExtensionById(int $idRessource) : ?string {
    	$sql = 'SELECT extension FROM ressource INNER JOIN ressource_langage USING(id_ressource) INNER JOIN langage USING(id_langage) WHERE id_ressource = :id_ressource';
    	$requete = self::$pdo->prepare($sql);
    	$requete->execute(['id_ressource' => $idRessource]);
    	$ligne = $requete->fetchColumn();
    	return $ligne !== false ? $ligne : null;
    }


    
    public function dupliquerRessource(int $idRessource,int $idUtilisateur) : ?int {
    	$ressourceCopiee = $this->findById($idRessource);
    	
    	if ($ressourceCopiee === null) {
    		return null;
    	}
    	
    	$requete = self::$pdo->prepare("INSERT INTO ressource(titre, description, contenu, id_utilisateur) VALUES( :titre, :description, :contenu, :id_utilisateur)");
    	$requete->execute(["titre" => $ressourceCopiee->getTitre(), "description" => $ressourceCopiee->getDescription(), "contenu" => $ressourceCopiee->getContenu(), "id_utilisateur" => $idUtilisateur]);
    	
    	return self::$pdo->lastInsertId();
    }

    public function findByDossier(int $idUtilisateur, ?int $idDossier) : array {
        $sql = 'SELECT r.id_ressource, r.titre, r.description, r.contenu, r.date_creation, u.id_utilisateur, u.nom, u.prenom 
        FROM ressource r INNER JOIN utilisateur2 u USING(id_utilisateur) WHERE id_utilisateur = :id_utilisateur AND id_dossier <=> :id_dossier ORDER BY titre';
        $requete = self::$pdo->prepare($sql);
        $requete->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_dossier' => $idDossier,
        ]);

        $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

        return array_map([Ressource::class, 'fromLigne'], $lignes);
    }

    public function findLangages() : array {
        $requete = self::$pdo->query('SELECT id_langage, libelle FROM langage ORDER BY libelle');
        $langages = [];
        while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
            $langages[(int) $ligne['id_langage']] = $ligne['libelle'];
        }
        return $langages;
    }


    public function ajouter(Ressource $ressource, int $idLangage, ?int $idDossier = null) : int {
        $requete = self::$pdo->prepare('INSERT INTO ressource (titre, description, contenu, id_utilisateur, id_dossier, date_creation) 
            VALUES (:titre, :description, :contenu, :id_utilisateur, :id_dossier, :date_creation)'
        );
        $requete->execute([
            'titre' => $ressource->getTitre(),
            'description' => $ressource->getDescription(),
            'contenu' => $ressource->getContenu(),
            'id_utilisateur' => $ressource->getIdUtilisateur(),
            'id_dossier' => $idDossier,
            'date_creation' => $ressource->getDateCreation()->format('Y-m-d H:i:s'),
        ]);
        $idRessource = (int) self::$pdo->lastInsertId();

        try {
            $requete = self::$pdo->prepare(
                'INSERT INTO ressource_langage (id_ressource, id_langage)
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

    public function filtrer(string $query, string $filtre) : ?array {
    $filtreChaineSQl = '';
    $marqueurs = [];

    if ($query === '') {
        return [
            'filtre_chaine' => '',
            'marqueurs' => [],
        ];
    }

    switch ($filtre) {
        case 'titre':
          $filtreChaineSQl .= 'titre REGEXP :titre';
          $marqueurs['titre'] = '\\b' . preg_quote(strtolower($query), '/');
          break;
        case 'description':
          $filtreChaineSQl .= 'description REGEXP :description';
          $marqueurs['description'] = '\\b' . preg_quote(strtolower($query), '/');
          break;
        case 'contenu':
          $filtreChaineSQl .= 'contenu REGEXP :contenu';
          $marqueurs['contenu'] = '\\b' . preg_quote(strtolower($query), '/');
          break;
        case 'tous':
          $filtreChaineSQl .= 'titre REGEXP :titre OR description REGEXP :description OR contenu REGEXP :contenu';
          $marqueurs['titre'] = '\\b' . preg_quote(strtolower($query), '/');
          $marqueurs['description'] = '\\b' .  preg_quote(strtolower($query), '/');
          $marqueurs['contenu'] = '\\b' . preg_quote(strtolower($query), '/');
          break;
    }

    return [
      'filtre_chaine' => $filtreChaineSQl,
      'marqueurs' => $marqueurs,
    ];

    }

    public function rechercher(string $query, string $filtre) : array {

    $sql = 'SELECT r.id_ressource, r.titre, r.description, r.contenu,r.date_creation, u.id_utilisateur, u.nom, u.prenom
    FROM ressource r INNER JOIN utilisateur2 u USING(id_utilisateur) WHERE r.date_suppression IS NULL AND ';

    $filtreTab = $this->filtrer($query, $filtre);
    $sql .= $filtreTab['filtre_chaine'];

    $requete = self::$pdo->prepare($sql);
    $requete->execute($filtreTab['marqueurs']);

    $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

    return array_map([Ressource::class, 'fromLigne'], $lignes);

    }

	public function supprimer(int $idRessource) : bool {
		$requete = self::$pdo->prepare('UPDATE ressource SET date_suppression = NOW() WHERE id_ressource = :id_ressource');
		return $requete->execute(['id_ressource' => $idRessource]);
	}
	
	public function restaurer(int $idRessource) : bool {
		$requete = self::$pdo->prepare('UPDATE ressource SET date_suppression = NULL WHERE id_ressource = :id_ressource');
		return $requete->execute(['id_ressource' => $idRessource]);
	}
	
        public function supprimerDefinitivement(int $idRessource) : bool {
		$requetePartage = self::$pdo->prepare('DELETE FROM partager_ressource WHERE id_ressource = :id_ressource');
		$requetePartage->execute(['id_ressource' => $idRessource]);

		$requeteLangage = self::$pdo->prepare('DELETE FROM ressource_langage WHERE id_ressource = :id_ressource');
		$requeteLangage->execute(['id_ressource' => $idRessource]);

		$requete = self::$pdo->prepare('DELETE FROM ressource WHERE id_ressource = :id_ressource');
		return $requete->execute(['id_ressource' => $idRessource]);
   	 }

}
