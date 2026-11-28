<?php

class Utilisateur {
    private ?int $id;
    private string $nom;
    private string $email;
    private string $mdpHashe;
    private int $dateCreation;

    public function __construct(?int $id = NULL) {
        $this->id = null;
    }

    public static function fromFormulaire(array $donnees, ?int $id = NULL) : self {
        $utilisateur = new self($id);

        $utilisateur->nom = $donnees['nom'];
        $utilisateur->email = $donnees['email'];
        $utilisateur->mdpHashe = $donnees['mdp'];
        $utilisateur->dateCreation = $donnees['date_creation'];

        return $utilisateur;
    }

    public static function fromLigne(array $ligne) : self {
        $utilisateur = new self((int)$ligne['id']);

        $utilisateur->nom = $ligne['nom'];
        $utilisateur->email = $ligne['email'];
        $utilisateur->mdpHashe = $ligne['mdp'];
        $utilisateur->dateCreation = $ligne['date_creation'];

        return $utilisateur;
    }

    public function getId() : int { return $this->id; }

    public function getNom() : string { return $this->nom; }

    public function getEmail() : string { return $this->email; }

    public function getMdpHashe() : string { return $this->mdpHashe; }

    public function getDateCreation() : string { return $this->dateCreation; }


}