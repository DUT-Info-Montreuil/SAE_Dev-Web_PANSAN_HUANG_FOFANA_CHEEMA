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

        $this->affichePage('Formulaire de connexion', $contexte);
        
    }
}