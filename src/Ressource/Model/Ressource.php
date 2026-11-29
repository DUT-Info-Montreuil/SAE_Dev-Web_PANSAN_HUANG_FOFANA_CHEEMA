<?php

class Ressource {

    private ?int $id;
    private string $titre;
    private string $description;
    private string $contenu;
    private int $idUtilisateur;

    public function __construct(?int $id = NULL) {
        $this->id = $id;
    }

    public static function fromFormulaire(array $donnees, ?int $id = NULL) : self {
        $ressource = new self($id);
        $ressource->titre = $donnees['titre'];
        $ressource->description = $donnees['description'];
        $ressource->contenu = $donnees['contenu'];
        $ressource->idUtilisateur = $donnees['id_utilisateur'];
        return $ressource;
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
        return $this->idUtilisateur;
    }

    public static function fromLigne(array $ligne): self{
        $ressource = new self((int)$ligne["id_ressource"]);
        $ressource->titre = $ligne["titre"];
        $ressource->description = $ligne["description"];
        $ressource->contenu = $ligne["contenu"];
        $ressource->idUtilisateur = ((int) $ligne["id_utilisateur"]);
        return $ressource;
    }
}