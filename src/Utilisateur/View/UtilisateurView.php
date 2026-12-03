<?php

require_once __DIR__ . '/../../Commun/Vue.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Csrf.php';

class UtilisateurView extends Vue {
    public function afficherFormulaireConnexion(array $contexte) {
        $this->debutePage();
        $erreurs = $contexte['erreurs'] ?? [];
        echo '
        <form class="form-login wrapper-sign-in" action="index.php?module=utilisateur&route=connecter" method="post">
            <h1>Connexion</h1>
            <input type="hidden" name="csrf" value="'. e(Csrf::jeton()) . '">

            <div class="form-column">
                <label for="email">Email</label>
                <input placeholder="jean@example.com" type="email" name="email" id="email">
            </div>
            
            <div class="sign-in-password">
                <label for="mdp">Mot de passe</label>
                <input placeholder="********" type="password" name="mdp" id="mdp">
                '.(!empty($erreurs['connexion']) ? '<p class="erreur">'.htmlspecialchars($erreurs['connexion']).'</p>' : '').'
            </div>

            <button class="btn form-sign-btn" type="submit">Se connecter</button>

            <div class="sign-complementary">
                <a class="sign-in-no-account" href="index.php?module=utilisateur&route=formulaire_inscription">Pas encore de compte ?</a>
                <a class="sign-in-forgotten" href="">Mot de passe oublié ?</a>
            </div>
        </form>';
        
        $this->affichePage('Formulaire de connexion', $contexte);
        
    }
    
    
    public function afficherFormulaireInscription(array $contexte) {
    $this->debutePage();
    $erreurs = $contexte['erreurs'] ?? [];
    
    echo '
    <form class="form-login wrapper-signup" action="index.php?module=utilisateur&route=inscrire" method="post">
        <h1>Inscription</h1>
        
        <input type="hidden" name="csrf" value="'.e(Csrf::jeton()).'">

        <div class="signup-name-wrapper">
            <div class="form-column">
                <label for="nom">Nom</label>
                <input placeholder="Jean" type="text" name="nom" id="nom" value="'.e($contexte['nom'] ?? '').'" >
            	'.(!empty($erreurs['nom']) ? '<p class="erreur">'.htmlspecialchars($erreurs['nom']).'</p>' : '').'
            </div>
            
            <div class="form-column">
                <label for="prenom">Prénom</label>
                <input placeholder="Dupont" type="text" name="prenom" id="prenom" value="'.e($contexte['prenom'] ?? '').'">
                '.(!empty($erreurs['prenom']) ? '<p class="erreur">'.htmlspecialchars($erreurs['prenom']).'</p>' : '').'
            </div>
        </div>
        
        <div class="form-column">
            <label for="nomUtilisateur">Nom d\'utilisateur</label>
            <input placeholder="username" type="text" name="nomUtilisateur" id="nomUtilisateur" value="'.e($contexte['nomUtilisateur'] ?? '').'">
            '.(!empty($erreurs['nomUtilisateur']) ? '<p class="erreur">'.htmlspecialchars($erreurs['nomUtilisateur']).'</p>' : '').'
        </div>

        <div class="form-column">
            <label for="email">Email</label>
            <input placeholder="jdupont@gmail.com" type="email" name="email" id="email" value="'.e($contexte['email'] ?? '').'">
            '.(!empty($erreurs['email']) ? '<p class="erreur">'.htmlspecialchars($erreurs['email']).'</p>' : '').'
        </div>
	
        <div class="form-column">
            <label for="mdp">Mot de passe</label>
            <input placeholder="*******" type="password" name="mdp" id="mdp">
            '.(!empty($erreurs['mdp']) ? '<p class="erreur">'.htmlspecialchars($erreurs['mdp']).'</p>' : '').'
        </div>
        
        <div class="form-column">
            <label for="mdpVerif">Mot de passe de confirmation</label>
            <input placeholder="*******" type="password" name="mdpVerif" id="mdpVerif">
            '.(!empty($erreurs['mdpVerif']) ? '<p class="erreur">'.htmlspecialchars($erreurs['mdpVerif']).'</p>' : '').'
        </div>
   
        <button class="btn form-sign-btn" type="submit">Créer mon compte</button>

        <div class="sign-complementary">
            <a class="sign-in-no-account" href="index.php?module=utilisateur&route=formulaire_connexion">Déjà un compte ?</a>
        </div>

    </form>';

    $this->affichePage('Formulaire d’inscription', $contexte);
}
}
