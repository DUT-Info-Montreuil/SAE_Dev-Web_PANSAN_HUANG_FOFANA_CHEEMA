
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


        <form class="header-search" action="index.php" method="get">
            <input type="hidden" name="module" value="ressource">
            <input type="hidden" name="route" value="rechercher">
            <div class="search-bar-ressources">
                <input class="search-bar-input" type="search" name="query" id="query" placeholder="Recherchez une ressource...">
                <button type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>
        <ul class="nav-header-connexion">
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
        <button class="hamburger-btn">
            <i class="fa-solid fa-bars"></i>
        </button>
        <nav class="navigation-mobile">
            <ul>
                <li class="mobile-window-section close-section">
                    <span>Menu</span>
                    <button class="close-mobile-window"><i class="fa-solid fa-xmark"></i></button>
                </li>
                <li>
                    <a href="index.php" class="mobile-window-section">
                        <span>Accueil</span>
                        <i class="fa-solid fa-house-chimney"></i>
                    </a>
                </li>
                <li>
                    <a href="" class="mobile-window-section">
                        <span>À propos</span>
                        <i class="fa-solid fa-info"></i>
                    </a>
                </li>
                <?php if ($utilisateurConnecte === null) : ?>
                <li>
                    <a href="index.php?module=utilisateur&route=formulaire_inscription" class="mobile-window-section">
                        <span>S'inscrire</span>
                        <i class="fa-solid fa-user"></i>
                    </a>
                </li>
                <li>
                <a href="index.php?module=utilisateur&route=formulaire_connexion" class="mobile-window-section">
                    <span>Se connecter</span>
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                </a>
                </li>
                <?php else : ?>
                <li>
                    <details class="mobile-user-section">
                        <summary class="mobile-window-section "><?= e($utilisateurConnecte->getNom()) ?><i class="fa-solid fa-angle-up"></i></summary>
                        <ul>
                            <li>
                                <a href="index.php?module=dossier&route=mes_dossiers" class="mobile-user-sub-section">
                                    <span>Mes dossiers</span>
                                    <i class="fa-solid fa-folder"></i>
                                </a>
                            </li>
                                <li>
                                <a href="index.php?module=ressource&route=mes_ressources" class="mobile-user-sub-section">
                                    <span>Mes ressources</span>
                                    <i class="fa-solid fa-book"></i>
                                </a>
                            </li>
                        </ul>
                    </details>
                </li>
                <li class="mobile-window-section">
                    <form action="index.php?module=utilisateur&route=deconnecter" method="post">
                        <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                        <button type="submit">Se déconnecter</button>
                    </form>
                    <i class="fa-solid fa-right-from-bracket"></i>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </nav>
</header>
