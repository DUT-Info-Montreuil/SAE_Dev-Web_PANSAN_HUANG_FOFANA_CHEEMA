<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Csrf.php';

class RessourceView extends Vue {

    public function afficherListe(array $ressources) {

        $this->debutePage();
        $idUtilisateurConnecte = filter_var($_SESSION['id_utilisateur'] ?? null, FILTER_VALIDATE_INT);

        echo '<div class="container-ressources"><h1 class="home-title-welcome">Liste des ressources</h1><ul>';
        foreach ($ressources as $ressource) {
            echo '<li class="ressource-card">
                    <div class="ressource-card-header">
                        <h2 class="ressource-card-title">' . e($ressource->getTitre()) . '</h2>
                    </div>
                    <div class="ressource-card-author-languagage">
                        <p class="ressource-card-author-name">Auteur : ' . e($ressource->getNomUtilisateur()) . ', a ' . e($ressource->getDateCreation()->format('H:i:s d/m/Y')) . ' </p>
                    </div>
                    <p class="ressource-card-description">' . e($ressource->getDescription()) . '</p>
                    <pre class="ressource-card-code"><code class="result-ressource-code">' . e($ressource->getContenu()) . '</code></pre>
                 
                    <div class="ressource-card-options">
                        <button class="btn btn-copy" type="button">Copier</button>
                        <a class="btn btn-download" href="index.php?module=ressource&amp;route=telecharger&amp;id=' . (int) $ressource->getId() . '">Télécharger</a>';

            if ($idUtilisateurConnecte !== false && $idUtilisateurConnecte === $ressource->getIdUtilisateur()) {
                echo '
                        <form action="index.php?module=ressource&amp;route=supprimer" method="post" onsubmit="return confirm(\'Voulez-vous vraiment supprimer cette ressource ?\');">
                            <input type="hidden" name="csrf" value="' . e(Csrf::jeton()) . '">
                            <input type="hidden" name="id_ressource" value="' . (int) $ressource->getId() . '">
                            <button class="btn btn-delete" type="submit">Supprimer</button>
                        </form>';
            }

            echo '
                    </div>
                    </li>
                ';
        }
        echo '</ul></div>';
        $this->affichePage('Ressources');
    }

    public function afficherFormulaireAjout(array $langages, bool $succes = false, array $contexte = []) : void {
        $this->debutePage();

        if ($succes) {
            echo '<p>Ressource enregistrée.</p>';
        }

        if (count($langages) === 0) {
            echo '<p>Aucun langage n\'est disponible pour le moment.</p>';
        } else {
            echo '
            <form class="form-login wrapper-create-ressource" action="index.php?module=ressource&amp;route=ajouter" method="post">
            <h1>Créer une ressource</h1>
            <input type="hidden" name="csrf" value="' . e(Csrf::jeton()) . '">
            
            <div class="form-column">
              <label for="titre">Titre</label>
              <input type="text" name="titre" id="titre" maxlength="50" required>
            </div>
            
            <label for="id_langage">Langage</label>
            <select name="id_langage" id="id_langage" required>';

            foreach ($langages as $id => $libelle) {
                echo '<option value="' . $id . '">' . e($libelle) . '</option>';
            }

            echo '
            </select>
            
            <div class="form-column">
              <label for="description">Description</label>
              <textarea name="description" id="description" rows="4" required></textarea>
            </div>

            <div class="form-column">
                <label for="contenu">Code</label>
                <textarea name="contenu" id="contenu" rows="15" required></textarea>
            </div>

            <button class="btn form-sign-btn" type="submit">Enregistrer la ressource</button>
            </form>';
        }

        $this->affichePage('Créer une ressource', $contexte);
    }

    public function afficherRecherche(array $ressources, string $query) {
        $this->debutePage();
        
        echo '
        <div class="container-ressources">
        <h1 class="home-title-welcome" >Page d\'accueil</h1>
        ';

        if (empty($ressources)) {
            echo '
            <div class="wrapper-no-results">
                <i class="fa-solid fa-magnifying-glass-minus"></i>
                <h2 class="no-results-found-header">C\'est ballot...</h2>
                <p class="no-results-found-para">Aucun résultat trouvé pour "' . e($query) . '"</p>
                <p>Essayez avec un autre terme.</p>
            </div>
            ';
        }

        else {
            echo '
            <ul class="wrapper-result-list">
            <div class="form-search-advanced">
                <form class="form-search-detailled" action="index.php" method="get">
                    <input type="hidden" name="module" value="ressource">
                    <input type="hidden" name="route" value="rechercher">

                    <div class="search-advanced-bar">
                        <input type="text" name="query" id="query" placeholder="Recherchez une ressource...">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <button class="btn btn-search-advanced" type="submit">Rechercher</button>
                    </div>

                    <a href="#" class="btn-additional-info">
                        <i class="fa-solid fa-plus"></i>
                        Plus d\'options de recherche
                    </a>
                    
                    <div class="wrapper-search-additional">
                        <div class="search-additional-info">
                            <fieldset class="search-choices-container">
                                <legend>Effectuer des recherches pour</legend>
                                <div class="wrap-radio">
                                    <input type="radio" name="filtre" id="titre" value="titre" checked="">
                                    <label for="titre">Titre uniquement</label>
                                </div>
                                <div class="wrap-radio">
                                    <input type="radio" name="filtre" id="description" value="description">
                                    <label for="description">Description uniquement</label>
                                </div>
                                <div class="wrap-radio">
                                    <input type="radio" name="filtre" id="contenu" value="contenu">
                                    <label for="contenu">Contenu du code uniquement</label>
                                </div>
                                <div class="wrap-radio">
                                    <input type="radio" name="filtre" id="tous" value="tous">
                                    <label for="tous">Titre, description et contenu de code</label>
                                </div>
                            </fieldset>
                        </div>

                        <div class="wrap-additional-search-submit">
                            <button class="additional-close-btn" type="button">Annuler</button>
                            <button class="additional-search" type="submit"><i class="fa-solid fa-magnifying-glass"></i>Rechercher</button>
                        </div>
                    </div>
                </form>
            </div>';
            foreach ($ressources as $ressource) {
                echo '<li class="ressource-card">
                    <div class="ressource-card-header">
                        <h2 class="ressource-card-title">' . e($ressource->getTitre()) . '</h2>
                        <p class="ressource-card-searched">Résultats trouvés pour : <span class="ressource-searched-word">' . e($query) . '</span></p>
                    </div>
                    <div class="ressource-card-author-languagage">
                        <p class="ressource-card-author-name">Auteur : ' . e($ressource->getNomUtilisateur()) . ' </p>
                    </div>
                    <p class="ressource-card-description">' . e($ressource->getDescription()) . '</p>
                    <pre class="ressource-card-code"><code class="result-ressource-code">' . e($ressource->getContenu()) . '</code></pre>

                    <div class="ressource-card-options">
                        <button class="btn btn-copy" type="button">Copier</button>
                    </div>
                    </li>
                ';
        }
        
        echo '</ul></div>';
    }

        $this->affichePage('Liste de ressources');
    }
}
      
