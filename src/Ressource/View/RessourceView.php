<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../Model/Ressource.php';

class RessourceView extends Vue {

    public function afficherRessourceRecherchee(array $ressources, string $query) {
        $this->debutePage();
        
        echo '
        <div class="container-ressources">
        <h1 class="home-title-welcome" >Page d\'accueil</h1><ul class="wrapper-result-list">
        ';

        if (empty($ressources)) {
            echo '
            <h2 class="no-results-found-header">C\'est ballot...</h2>
            <p class="no-results-found-para">Aucun résultat trouvé pour "' . e($query) . '"</p>
            <p>Essayez avec un autre terme.</p>
            ';
        }

        else {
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
