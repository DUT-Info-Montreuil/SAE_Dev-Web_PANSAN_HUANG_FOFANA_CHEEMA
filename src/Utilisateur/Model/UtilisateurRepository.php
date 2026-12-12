<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Utilisateur.php';

class UtilisateurRepository extends BDD {
    public function findById(int $id) : ?Utilisateur {
        $sql = 'SELECT * FROM utilisateur2 WHERE id_utilisateur = :id_utilisateur';
        $requete = self::$pdo->prepare($sql);
        $requete->execute([
            'id_utilisateur' => $id,
        ]);


        $ligne = $requete->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : Utilisateur::fromLigne($ligne);
    }

    public function findByEmail(string $email) : ?Utilisateur {
        $sql = 'SELECT * FROM utilisateur2 WHERE email = :email';
        $requete = self::$pdo->prepare($sql);
        $requete->execute([
            'email' => $email,
        ]);

        $ligne = $requete->fetch(PDO::FETCH_ASSOC);

        return $ligne === false ? null : Utilisateur::fromLigne($ligne);
    }
    
    
    	public function ajouter(Utilisateur $utilisateur) : int {
		$requete = self::$pdo->prepare("INSERT INTO utilisateur2(nom,prenom,nom_utilisateur,email,mot_de_passe_hash,date_creation) VALUES( :nom, :prenom, :nom_utilisateur, :email, :mot_de_passe_hash, :date_creation)");
		$requete->execute([
			'nom' => $utilisateur->getNom(),
			'prenom' => $utilisateur->getPrenom(),
			'nom_utilisateur' => $utilisateur->getNomUtilisateur(),
			'email' => $utilisateur->getEmail(),
			'mot_de_passe_hash' => $utilisateur->getMdpHashe(),
			'date_creation' => $utilisateur->getDateCreation()->format('Y-m-d H:i:s')
		]);
		return self::$pdo->lastInsertId();
	}
	
	
	public function emailExisteDeja(string $email): bool {
		$sql = 'SELECT COUNT(*) FROM utilisateur2 WHERE email = :email';
		$requete = self::$pdo->prepare($sql);
		$requete->execute(['email' => $email]);

 	 	 return $requete->fetchColumn() > 0;
	}
	
	public function nomUtilisateurExisteDeja(string $nomUtilisateur) : bool {
		$sql = 'SELECT COUNT(*) FROM utilisateur2 WHERE nom_utilisateur = :nomUtilisateur';
		$requete = self::$pdo->prepare($sql);
		$requete->execute(['nomUtilisateur' => $nomUtilisateur]);

 	 	return $requete->fetchColumn() > 0;
	}
	
	
	
	
	
public function enregistrerTokenReinitialisation(int $idUtilisateur, string $tokenHash, string $dateExpiration): void  {
    $requete = self::$pdo->prepare(
        'DELETE FROM reinitialisation_mot_de_passe
         WHERE id_utilisateur = :id_utilisateur'
    );

    $requete->execute([
        'id_utilisateur' => $idUtilisateur
    ]);

    $requete = self::$pdo->prepare(
        'INSERT INTO reinitialisation_mot_de_passe
         (id_utilisateur, token_hash, date_expiration)
         VALUES (:id_utilisateur, :token_hash, :date_expiration)'
    );

    $requete->execute([
        'id_utilisateur' => $idUtilisateur,
        'token_hash' => $tokenHash,
        'date_expiration' => $dateExpiration
    ]);
}


public function findByTokenReinitialisation(string $tokenHash): ?array {

    $requete = self::$pdo->prepare(
        'SELECT id, id_utilisateur
         FROM reinitialisation_mot_de_passe
         WHERE token_hash = :token_hash
         AND date_expiration > UTC_TIMESTAMP()
         LIMIT 1'
    );

    $requete->execute([
        'token_hash' => $tokenHash
    ]);

    $ligne = $requete->fetch(PDO::FETCH_ASSOC);

    return $ligne === false ? null : $ligne;
}


public function reinitialiserMotDePasse(string $tokenHash,string $nouveauMotDePasseHash): bool {
    $requete = self::$pdo->prepare(
        'SELECT id, id_utilisateur
         FROM reinitialisation_mot_de_passe
         WHERE token_hash = :token_hash
         AND date_expiration > UTC_TIMESTAMP()'
    );

    $requete->execute([
        'token_hash' => $tokenHash
    ]);

    $demande = $requete->fetch(PDO::FETCH_ASSOC);

    if ($demande === false) {
        return false;
    }

    $requete = self::$pdo->prepare(
        'UPDATE utilisateur2
         SET mot_de_passe_hash = :mot_de_passe_hash
         WHERE id_utilisateur = :id_utilisateur'
    );

    $requete->execute([
        'mot_de_passe_hash' => $nouveauMotDePasseHash,
        'id_utilisateur' => $demande['id_utilisateur']
    ]);

    $requete = self::$pdo->prepare(
        'DELETE FROM reinitialisation_mot_de_passe
         WHERE id = :id'
    );

    $requete->execute([
        'id' => $demande['id']
    ]);

    return true;
}





}

?>
