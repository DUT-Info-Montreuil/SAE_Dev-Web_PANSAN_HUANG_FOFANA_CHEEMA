<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Csrf.php';

class RessourceView extends Vue {

    public function afficherListe(array $ressources, bool $espacePersonnel = false, string $titre = 'Liste des ressources', array $favoris = []) {
        $this->debutePage();
        $idUtilisateurConnecte = filter_var($_SESSION['id_utilisateur'] ?? null, FILTER_VALIDATE_INT);

        echo '<div class="container-ressources">';
        if ($espacePersonnel) {
            if (($_GET['route'] ?? '') === 'corbeille') {
        echo '<a class="btn btn-create-ressource" href="index.php?module=ressource&amp;route=mes_ressources">Accéder aux ressources</a>';
    } else {
        echo '<a class="btn btn-create-ressource" href="index.php?module=ressource&amp;route=formulaire_ajout">Créer une ressource</a>';
        echo '<a class="btn btn-create-ressource btn-corbeille" href="index.php?module=ressource&amp;route=corbeille">Accéder à la corbeille</a>';
    }
        }
        echo '<h1 class="home-title-welcome">' . e($titre) . '</h1><ul>';
        foreach ($ressources as $ressource) {
            echo '<li class="ressource-card">
                    <div class="ressource-card-header">
                        <h2 class="ressource-card-title">' . e($ressource->getTitre()) . '</h2>
                    </div>
                    <div class="ressource-card-author-languagage">
                        <p class="ressource-card-author-name">Auteur : ' . e($ressource->getNomUtilisateur()) . ', a ' . e($ressource->getDateCreation()->format('H:i:s d/m/Y')) . ' </p>
                    </div>
                    <p class="ressource-card-description">' . e($ressource->getDescription()) . '</p>
                    <details class="ressource-card-details">
    <summary>Afficher le code</summary>
    <pre class="ressource-card-code"><code class="result-ressource-code">' . e($ressource->getContenu()) . '</code></pre>
</details>
                 
                    <div class="ressource-card-options">
                        <button class="btn btn-copy" type="button">Copier</button>
                        <a class="btn btn-download" href="index.php?module=ressource&amp;route=telecharger&amp;id=' . (int) $ressource->getId() . '">Télécharger</a>';
if ($idUtilisateurConnecte !== false) {
    $estFavori = in_array((int) $ressource->getId(), $favoris, true);
    $action = $estFavori ? 'retirer' : 'ajouter';
    $icone = $estFavori ? 'fa-solid fa-star' : 'fa-regular fa-star';
    $infobulle = $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris';

    echo '<form method="post" action="index.php?module=ressource&amp;route=favori">';
    echo '<input type="hidden" name="csrf" value="' . e(Csrf::jeton()) . '">';
    echo '<input type="hidden" name="id_ressource" value="' . (int) $ressource->getId() . '">';
    echo '<input type="hidden" name="retour" value="' . e($_SERVER['QUERY_STRING'] ?? 'module=ressource') . '">';
    echo '<button class="btn btn-favori" type="submit" name="action" value="' . $action . '" title="' . $infobulle . '" aria-label="' . $infobulle . '"><i class="' . $icone . '"></i></button>';
    echo '</form>';
}
if ($idUtilisateurConnecte !== false && $idUtilisateurConnecte === $ressource->getIdUtilisateur()) {

    if ($ressource->getDateSuppression() === null) {
        // Ressource active : suppression temporaire
        echo '
            <form action="index.php?module=ressource&amp;route=supprimer" method="post"
                  onsubmit="return confirm(\'Voulez-vous vraiment déplacer cette ressource dans la corbeille ?\');">
                <input type="hidden" name="csrf" value="' . e(Csrf::jeton()) . '">
                <input type="hidden" name="id_ressource" value="' . (int) $ressource->getId() . '">
                <button class="btn btn-delete" type="submit">Supprimer</button>
            </form>';
    } else {
        // Ressource dans la corbeille : restauration ou suppression définitive
        echo '
            <form action="index.php?module=ressource&amp;route=restaurer" method="post">
 		<input type="hidden" name="csrf" value="' . e(Csrf::jeton()) . '">
    		<input type="hidden" name="id_ressource" value="' . (int) $ressource->getId() . '">
    		<button class="btn btn-restaurer" type="submit">Restaurer</button>
	      </form>

            <form action="index.php?module=ressource&amp;route=supprimer_definitivement" method="post"
                  onsubmit="return confirm(\'Voulez-vous vraiment supprimer définitivement cette ressource ?\');">
                <input type="hidden" name="csrf" value="' . e(Csrf::jeton()) . '">
                <input type="hidden" name="id_ressource" value="' . (int) $ressource->getId() . '">
                <button class="btn btn-delete" type="submit">Supprimer définitivement</button>
            </form>';
    }
}

            echo '
                    </div>
                    </li>
                ';
        }
        echo '</ul></div>';
        $this->affichePage('Ressources');
    }

    public function afficherFormulaireAjout(array $langages, bool $succes = false, array $dossiers = [], ?int $idDossierChoisi = null) : void {
        $this->debutePage();

        $optionsDossiers = '<option value="">Aucun dossier</option>';
        foreach ($dossiers as $dossier) {
            $selected = $dossier->getId() === $idDossierChoisi ? ' selected' : '';
            $optionsDossiers .= '<option value="' . (int) $dossier->getId() . '"' . $selected . '>' . e($dossier->getNom()) . '</option>';
        }

        if ($succes) {
            echo '<p class="message-succes">Ressource enregistrée.</p>';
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
            
            <label for="id_dossier">Dossier</label>
            <select name="id_dossier" id="id_dossier">' . $optionsDossiers . '</select>
            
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

        $this->affichePage('Créer une ressource');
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

