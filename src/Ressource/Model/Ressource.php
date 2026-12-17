<?php

require_once __DIR__ . '/../../Utilisateur/Model/Utilisateur.php';

class Ressource {
    private ?int $id;
    private string $titre;
    private ?string $description;
    private string $contenu;
    private Utilisateur $utilisateur;
    private DateTimeImmutable $dateCreation;
    private ?DateTimeImmutable $dateSuppression = null;

    public function __construct(?int $id = NULL) {
        $this->id = $id;
    }

    public static function fromLigne(array $ligne) : self {
        $ressource = new self($ligne['id_ressource']);
        $ressource->titre = $ligne['titre'];
        $ressource->description = $ligne['description'];
        $ressource->contenu = $ligne['contenu'];
        $ressource->utilisateur = Utilisateur::fromLigneRessource($ligne);
        $ressource->dateCreation = new DateTimeImmutable($ligne['date_creation']);
	$ressource->dateSuppression = !empty($ligne['date_suppression']) 
    ? new DateTimeImmutable($ligne['date_suppression']) 
    : null;
        return $ressource;
    }

    public static function fromFormulaire(array $donnees, ?int $id = NULL) : self {
        $ressource = new self($id);
        $ressource->titre = $donnees['titre'];
        $ressource->description = $donnees['description'];
        $ressource->contenu = $donnees['contenu'];
        $ressource->utilisateur = new Utilisateur((int) $donnees['id_utilisateur']);
        $ressource->dateCreation = new DateTimeImmutable();

        return $ressource;
    }

    public static function filtresValides() : array {
        return [
            'tous',
            'titre',
            'description',
            'contenu',
        ];
    }

    public function getId() : ?int {
        return $this->id;
    }

    public function getTitre() : string {
        return $this->titre;
    }

    public function getDescription() : string {
        return $this->description;
    }

    public function getContenu() : string {
        return $this->contenu;
    }

    public function getIdUtilisateur() : int {
        return $this->utilisateur->getId();
    }

    public function getNomUtilisateur() : string {
        return $this->utilisateur->getNom();
    }
    
    public function getDateCreation() : DateTimeImmutable { return $this->dateCreation; }
    
    public function getDateSuppression(): ?DateTimeImmutable {
        return $this->dateSuppression;
    }

}
