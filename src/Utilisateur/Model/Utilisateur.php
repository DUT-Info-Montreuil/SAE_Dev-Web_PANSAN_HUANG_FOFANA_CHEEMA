<?php

class Utilisateur {
	private ?int $id;
	private string $nom;
	private string $prenom;
	private string $nomUtilisateur;
	private string $email;
	private string $mdpHashe;
	private DateTimeImmutable $dateCreation;

	public function __construct(?int $id = NULL) {
		$this->id = $id;
	}
	
	public static function fromFormulaire(array $donnees, ?int $id = NULL) : self {
       		$utilisateur = new self($id);
       		$utilisateur->nom = $donnees['nom'];
        	$utilisateur->prenom = $donnees['prenom'];
        	$utilisateur->nomUtilisateur = $donnees['nomUtilisateur'];
       		$utilisateur->email = $donnees['email'];
        	$utilisateur->mdpHashe = password_hash($donnees['mdp'], PASSWORD_DEFAULT);
        	$utilisateur->dateCreation = new DateTimeImmutable();

        	return $utilisateur;
	}
	
	public static function fromLigne(array $ligne) : self {
        	$utilisateur = new self((int)$ligne['id_utilisateur']);
        	$utilisateur->nom = $ligne['nom'];
        	$utilisateur->prenom = $ligne['prenom'];
        	$utilisateur->nomUtilisateur = $ligne['nom_utilisateur'];
        	$utilisateur->email = $ligne['email'];
        	$utilisateur->mdpHashe = $ligne['mot_de_passe_hash'];
        	$utilisateur->dateCreation = new DateTimeImmutable($ligne['date_creation']);

        	return $utilisateur;
    }

  	public static function fromLigneRessource(array $ligne) : self {
        $utilisateur = new self((int)$ligne['id_utilisateur']);

        $utilisateur->nom = $ligne['nom'];
        $utilisateur->prenom = $ligne['prenom'];

        return $utilisateur;
    }
	
	// Getters et Setters
	public function getId() : int { return $this->id; }

	public function getNom() : string { return $this->nom; }
    
	public function getPrenom() : string { return $this->prenom; }
	
	public function getNomUtilisateur() : string { return $this->nomUtilisateur; }

	public function getEmail() : string { return $this->email; }

	public function getMdpHashe() : string { return $this->mdpHashe; }

	public function getDateCreation() : DateTimeImmutable { return $this->dateCreation; }
    
	public function setId(int $id) : void {
    		$this->id = $id;
	}
    
}

