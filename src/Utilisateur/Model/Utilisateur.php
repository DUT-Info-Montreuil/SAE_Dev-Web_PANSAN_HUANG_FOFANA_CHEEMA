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
    
    
?>
