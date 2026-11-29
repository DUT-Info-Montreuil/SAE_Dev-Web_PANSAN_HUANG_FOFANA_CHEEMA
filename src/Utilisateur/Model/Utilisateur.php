<?php

class Utilisateur {
	private ?int $id;
	private string $nom;
	private string$prenom;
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
       		$utilisateur->email = $donnees['email'];
        	$utilisateur->mdpHashe = password_hash($donnees['mdp'], PASSWORD_DEFAULT);
        	$utilisateur->dateCreation = new DateTimeImmutable();

        	return $utilisateur;
	}
	
	
    
    
?>
