<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Csrf.php';

class DossierView extends Vue {

    public function afficherDossier(?Dossier $dossier, array $sousDossiers, array $ressources) : void {
        $this->debutePage();

        $idCourant = $dossier?->getId();
        $titre = $dossier === null ? 'Mes dossiers' : $dossier->getNom();

        echo '<div class="container-ressources"><h1 class="home-title-welcome">' . e($titre) . '</h1>';

        if ($dossier !== null) {
            $idParent = $dossier->getIdParent();
            $lienRetour = 'index.php?module=dossier&amp;route=liste' . ($idParent === null ? '' : '&amp;id=' . $idParent);
            echo '<a href="' . $lienRetour . '">&larr; Retour</a>';
        }

        // Création d'un dossier à cet endroit
        echo '
            <form class="form-login wrapper-create-ressource" action="index.php?module=dossier&amp;route=ajouter" method="post">
                <input type="hidden" name="csrf" value="' . e(Csrf::jeton()) . '">
                <input type="hidden" name="id_parent" value="' . ($idCourant ?? '') . '">
                <div class="form-column">
                    <label for="nom">Nouveau dossier</label>
                    <input type="text" name="nom" id="nom" maxlength="50" required>
                </div>
                <button class="btn form-sign-btn" type="submit">Créer le dossier</button>
            </form>';

        echo '<h2 class="home-title-welcome">Dossiers</h2>';

        if (empty($sousDossiers)) {
            echo '<p class="home-title-welcome">Aucun dossier ici.</p>';
        } else {
            echo '<ul>';
            foreach ($sousDossiers as $sousDossier) {
                echo '<li class="ressource-card">
                        <div class="ressource-card-header">
                            <h2 class="ressource-card-title">' . e($sousDossier->getNom()) . '</h2>
                        </div>
                        <p class="ressource-card-description">Créé le ' . e($sousDossier->getDateCreation()->format('d/m/Y')) . '</p>
                        <div class="ressource-card-options">
                            <a class="btn btn-download" href="index.php?module=dossier&amp;route=liste&amp;id=' . (int) $sousDossier->getId() . '">Ouvrir</a>
                            <form action="index.php?module=dossier&amp;route=supprimer" method="post" onsubmit="return confirm(\'Supprimer ce dossier et ses sous-dossiers ? Les ressources seront conservées.\');">
                                <input type="hidden" name="csrf" value="' . e(Csrf::jeton()) . '">
                                <input type="hidden" name="id_dossier" value="' . (int) $sousDossier->getId() . '">
                                <button class="btn btn-delete" type="submit">Supprimer</button>
                            </form>
                        </div>
                      </li>';
            }
            echo '</ul>';
        }

        echo '<h2 class="home-title-welcome">' . ($dossier === null ? 'Ressources sans dossier' : 'Ressources') . '</h2>';

        if (empty($ressources)) {
            echo '<p class="home-title-welcome">Aucune ressource ici.</p>';
        } else {
            echo '<ul>';
            foreach ($ressources as $ressource) {
                echo '<li class="ressource-card">
                        <div class="ressource-card-header">
                            <h2 class="ressource-card-title">' . e($ressource->getTitre()) . '</h2>
                        </div>
                        <p class="ressource-card-description">' . e($ressource->getDescription()) . '</p>
                        <div class="ressource-card-options">
                            <a class="btn btn-download" href="index.php?module=ressource&amp;route=telecharger&amp;id=' . (int) $ressource->getId() . '">Télécharger</a>
                        </div>
                      </li>';
            }
            echo '</ul>';
        }

        echo '</div>';

        $this->affichePage($titre);
    }
}