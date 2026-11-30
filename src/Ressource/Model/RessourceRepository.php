 <?php

 require_once __DIR__ . '/../../Commun/BDD.php';

 class RessourceRepository extends BDD {
   public function __construct() {
      parent::__construct();
   }

   // TODO: PREG_QUOTE() !!!
    public function filtrer(string $query, string $filtre) : ?array {
    $filtreChaineSQl = '';
    $marqueurs = [];

    switch ($filtre) {
      case 'titre':
          $filtreChaineSQl .= 'titre ~* :titre';
          $marqueurs['titre'] = $query;
          break;
        case 'description':
          $filtreChaineSQl .= 'description ~* :description';
          $marqueurs['description'] = $query;
          break;
        case 'contenu':
          $filtreChaineSQl .= 'contenu ~* :contenu';
          $marqueurs['contenu'] = $query;
          break;
        default:
          $filtreChaineSQl .= 'titre ~* :titre OR description ~* :description OR contenu ~* :contenu';
          $marqueurs['titre'] = '\y' . preg_quote($query, '/');
          $marqueurs['description'] = '\y' .  preg_quote($query, '/');
          $marqueurs['contenu'] = '\y' . preg_quote($query, '/');
          break;
    }

    return [
      'filtre_chaine' => $filtreChaineSQl,
      'marqueurs' => $marqueurs,
    ];

   }

   public function rechercher(string $query, string $filtre = 'tous') : array {

    $sql = 'SELECT r.id_ressource, r.titre, r.description, r.contenu, u.id_utilisateur, u.nom 
    FROM ressource r INNER JOIN utilisateur u USING(id_utilisateur) WHERE ';

    $filtreTab = $this->filtrer($query, $filtre);
    $sql .= $filtreTab['filtre_chaine'];

    $requete = self::$pdo->prepare($sql);
    $requete->execute($filtreTab['marqueurs']);

    $lignes = $requete->fetchAll(PDO::FETCH_ASSOC);

    return array_map([Ressource::class, 'fromLigne'], $lignes);

   }

   
 }