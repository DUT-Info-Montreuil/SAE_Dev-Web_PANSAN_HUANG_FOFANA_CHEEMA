
<header>
    <nav class="nav-header-main">
        
        <a href="">
            <img src="" alt="Logo CodeShelf">
        </a>
        
        <ul class="nav-header-contact">
            <li><a href="index.php">Accueil</a></li>
            <li><a href="">À propos</a></li>
            <li><a href="">Nous contacter</a></li>
            <li><a href="index.php?module=ressource&amp;route=mes_favoris">Mes favoris</a></li>
        </ul>


        <form action="index.php" method="get">
            <input type="hidden" name="module" value="ressource">
            <input type="hidden" name="route" value="rechercher">
            <div class="search-bar-ressources">
                <input class="search-bar-input" type="search" name="titre" id="titre" placeholder="Recherchez une ressource...">
                <button type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>
        <div class="dropdown">
    <details>
        <summary>Mon espace ▾</summary>

        <div class="dropdown-menu">
            <a href="index.php?module=dossier&route=mes_dossiers">
                Mes dossiers
            </a>

            <a href="index.php?module=ressource&route=mes_ressources">
                Mes ressources
            </a>
        </div>
    </details>
</div>
        <ul class="nav-header-connexion">
            <?php if ($utilisateurConnecte !== null) : ?>
                <li>
                    <p class="header-user-name"> <?= e($utilisateurConnecte->getNom()) ?></p>
                </li>
                <li>
                    <form action="index.php?module=utilisateur&route=deconnecter" method="post">
                        <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                        <button class="btn log-out" type="submit">Se déconnecter</button>
                    </form>
                </li>
            <?php else : ?>
            <li>
                <a class="btn sign-up" href="index.php?module=utilisateur&route=formulaire_inscription">S'inscrire</a>
            </li>

            <li>
                <a class="btn sign-in" href="index.php?module=utilisateur&route=formulaire_connexion">Se connecter</a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
