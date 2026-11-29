<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../Model/Ressource.php';

class RessourceView extends Vue {
    public function afficherListe(array $ressources) {
        $this->debutePage();
        
        echo '<h1 class="home-title-welcome" >Page d\'accueil</h1><ul class="wrapper-result-home">';
        foreach ($ressources as $ressource) {
            echo '<li class="container-result-ressource-home">
                <div class="result-ressource-header">
                    <h2>' . e($ressource->getTitre()) . '</h2>
                </div>
                <div class="result-ressource-auteurs-tag">
                    <div class="result-auteur">
                    </div>
                    <p>' . e($ressource->getDescription()) . '</p>
                    <pre class="result-ressource-code-wrapper">
                        <code class="result-ressource-code">' . e($ressource->getContenu()) . '</code>
                    </pre>
                </div>
            </li>';
        }

        echo '</ul>';
        $this->affichePage('Liste de ressources');
    }

    public function afficherRessourceRecherchee(array $ressources, string $query) {
        $this->debutePage();
        echo '
            <div class="result-searched-header">
                <h1 class="searched-result-title">Recherche de réssources</h1>
                <p class="searched-result-query">Résultats affichés pour la requête :' . e($query) . '</p>
                <p class="searched-result-count">0 résultats trouvés.</p>
            </div>
            
            ';

        foreach ($ressources as $ressource) {
            echo '<li class="container-result-ressource-home">
                <div class="result-ressource-header">
                    <h2>' . e($ressource->getTitre()) . '</h2>
                </div>
                <div class="result-ressource-auteurs-tag">
                    <div class="result-auteur">
                    </div>
                    <p>' . e($ressource->getDescription()) . '</p>
                    <pre class="result-ressource-code-wrapper">
                        <code class="result-ressource-code">' . e($ressource->getContenu()) . '</code>
                    </pre>
                </div>
            </li>';
        }

        $this->affichePage('Recherche de ressources');

    }
    
}
