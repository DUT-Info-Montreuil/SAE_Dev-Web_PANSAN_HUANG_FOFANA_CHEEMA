<?php $connecte = $contexte['connecte'] ?? null; ?>

<header>
    <nav class="nav-header-main">
        
        <a href="">
            <img src="" alt="Logo CodeShelf">
        </a>
    
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="#">À propos de nous</a></li>
            <li><a href="#">Nous contacter</a></li>
        </ul>

        <ul>
            <?php if ($connecte !== null && $connecte) : ?>
                <li>
                    <p><?= e($contexte['nom']) ?></p>
                </li>
                <li>
                    <form action="index.php?module=utilisateur&route=deconnecter" method="post">
                        <input type="hidden" name="csrf" value="<?= e(Csrf::jeton()) ?>">
                        <button type="submit">Se déconnecter</button>
                    </form>
                </li>
            <?php else : ?>
                <li>
                    <a href="index.php?module=utilisateur&route=formulaire_inscription">S'inscrire</a>
                </li>
                <li>
                    <a href="index.php?module=utilisateur&route=formulaire_connexion">Se connecter</a>
                </li>
            <?php endif; ?>
        </ul>

        <form action="index.php" method="get">
            <input type="hidden" name="module" value="ressource">
            <input type="hidden" name="route" value="rechercher">
            <div class="search-bar-ressources">
                <input type="text" name="titre" id="titre" placeholder="Recherchez une ressource...">
                <button type="submit">Rechercher</button>
            </div>
        </form>
    </nav>
</header>