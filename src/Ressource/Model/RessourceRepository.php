 <?php

 require_once __DIR__ . '/../../Commun/BDD.php';

 class RessourceRepository extends BDD {
   public function __construct() {
      parent::__construct();
   }

   public function findByTitre(string $titre) : array {
    $sql = 'SELECT r.id_ressource, r.titre, r.description, r.contenu, u.id_utilisateur, u.nom 
    FROM ressource r INNER JOIN utilisateur u USING(id_utilisateur)
    WHERE titre ~* :titre';
    $requete = self::$pdo->prepare($sql);
    $requete->execute([
      'titre' => '\y' . preg_quote($titre, '/'),
      /* '\y\ en postgresql permet de ne vérifier que le debut de chaque mot 
          preg_quote permet d'échapper les caractères spéciaux que l'utilisateur peut entrer ('\', '*', ...)
      */
    ]);

    $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

    return array_map([Ressource::class, 'fromLigne'], $lignes);

   }
   
 }