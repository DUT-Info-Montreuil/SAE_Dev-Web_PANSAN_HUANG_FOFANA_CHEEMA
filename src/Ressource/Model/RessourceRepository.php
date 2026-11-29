 <?php

 require_once __DIR__ . '/../../Commun/BDD.php';

 class RessourceRepository extends BDD {
   public function __construct() {
      parent::__construct();
   }

   public function findAll() : array {
      $sql = 'SELECT * FROM ressource';
      $lignes = self::$pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

      return array_map([Ressource::class, 'fromLigne'], $lignes);
   }

   public function findById(int $id) : ?Ressource {
      $sql = 'SELECT * FROM ressource WHERE id_ressource = :id_ressource';
      $requete = self::$pdo->prepare($sql);
      $requete->execute([
         'id_ressource' => $id,
      ]);

      $ligne = $requete->fetch(PDO::FETCH_ASSOC);

      return $ligne === false ? null : Ressource::fromLigne($ligne);
   }

   public function findByUtilisateur(int $idUtilisateur) : array {
      $sql = 'SELECT * FROM ressource WHERE id_utilisateur = :id_utilisateur';
      $requete = self::$pdo->prepare($sql);
      $requete->execute([
         'id_utilisateur' => $idUtilisateur,
      ]);

      $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

      return array_map([Ressource::class, 'fromLigne'], $lignes);
   }

   public function findByTitre(string $titre) : array {
      $sql = "SELECT * FROM ressource WHERE titre ~* :titre";
      $requete = self::$pdo->prepare($sql);
      $requete->execute([
         'titre' => '\y' . $titre,
      ]);

      $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

      return array_map([Ressource::class, 'fromLigne'], $lignes);
   }

   
 }