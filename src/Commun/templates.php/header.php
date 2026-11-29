<header>
    <nav class="nav-header-main">
        
        <a href="">
            <img src="" alt="Logo CodeShelf">
        </a>


        <ul class="nav-header-contact">
            <li><a href="">Accueil</a></li>
            <li><a href="">À propos</a></li>
            <li><a href="">Nous contacter</a></li>
        </ul>

        <form action="index.php?module=ressource&route=rechercher" method="get">
            <div class="search-bar-ressources">
                <input class="search-bar-input" type="search" name="titre" id="titre" placeholder="Recherchez une ressource...">
                <button type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>

        <ul class="nav-header-connexion">
            <li>
                <a class="btn sign-up" href="">S'inscrire</a>
            </li>

            <li>
                <a class="btn sign-in" href="">Se connecter</a>
            </li>

            <li>
                <a class="btn log-out" href="">Se déconnecter</a>
            </li>
        </ul>
    </nav>
</header>