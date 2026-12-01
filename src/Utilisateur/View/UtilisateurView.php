<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Csrf.php';

class UtilisateurView extends Vue {
    public function afficherFormulaireConnexion(array $contexte) {
        $this->debutePage();
        
        echo '
        <form action="index.php?module=utilisateur&route=connecter" method="post">
        <input type="hidden" name="csrf" value="'. e(Csrf::jeton()) . '">

        <label for="email">Email</label>
        <input type="email" name="email" id="email">
        
        <label for="mdp">Mot de passe</label>
        <input type="password" name="mdp" id="mdp">

        <button type="submit">Se connecter</button>
        </form>';
        
        ?>
            <a href="index.php?module=utilisateur&route=formulaire_inscription">
        Inscrivez-vous
    </a>
	<?php
        $this->affichePage('Formulaire de connexion', $contexte);
        
    }
    
    
    public function afficherFormulaireInscription(array $contexte) {
    $this->debutePage();

    echo '
    <form action="index.php?module=utilisateur&route=inscrire" method="post">

        <input type="hidden" name="csrf" value="'.e(Csrf::jeton()).'">

        <label for="nom">Nom</label>
        <input type="text" name="nom" id="nom" required>

        <label for="prenom">Prénom</label>
        <input type="text" name="prenom" id="prenom" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" required>

        <label for="mdp">Mot de passe</label>
        <input type="password" name="mdp" id="mdp" required>
        
        <label for="mdpConfirmation">Mot de passe de confirmation</label>
        <input type="password" name="mdpConfirmation" id="mdpConfirmation" required>

        <button type="submit">Créer mon compte</button>

    </form>';

    $this->affichePage('Formulaire d’inscription', $contexte);
}
}
