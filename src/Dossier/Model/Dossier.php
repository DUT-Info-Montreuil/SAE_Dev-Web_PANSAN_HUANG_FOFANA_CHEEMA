<?php

class Dossier {
    private ?int $id;
    private string $nom;
    private int $idUtilisateur;
    private ?int $idParent;
    private DateTimeImmutable $dateCreation;

    public function __construct(?int $id = NULL) {
        $this->id = $id;
    }

    public static function fromLigne(array $ligne) : self {
        $dossier = new self((int) $ligne['id_dossier']);
        $dossier->nom = $ligne['nom'];
        $dossier->idUtilisateur = (int) $ligne['id_utilisateur'];
        $dossier->idParent = $ligne['id_dossier_parent'] === null ? null : (int) $ligne['id_dossier_parent'];
        $dossier->dateCreation = new DateTimeImmutable($ligne['date_creation']);

        return $dossier;
    }

    public static function fromFormulaire(string $nom, int $idUtilisateur, ?int $idParent) : self {
        $dossier = new self();
        $dossier->nom = $nom;
        $dossier->idUtilisateur = $idUtilisateur;
        $dossier->idParent = $idParent;
        $dossier->dateCreation = new DateTimeImmutable();

        return $dossier;
    }

    public function getId() : ?int {
        return $this->id;
    }

    public function getNom() : string {
        return $this->nom;
    }

    public function getIdUtilisateur() : int {
        return $this->idUtilisateur;
    }

    public function getIdParent() : ?int {
        return $this->idParent;
    }

    public function getDateCreation() : DateTimeImmutable {
        return $this->dateCreation;
    }
}