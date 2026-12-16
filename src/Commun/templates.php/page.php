<?php require_once __DIR__ . '/../Xss.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="script.js" defer></script>
    <title><?= e($titre) ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>
<body>
    <?php require __DIR__ . '/header.php'; ?>
    <main>
        <?= $contenu ?>
    </main>
    <?php require __DIR__ . '/footer.php'; ?>
    
    <script src="js/jquery-4.0.0.min.js"></script>
    <script src="js/connexion.js"></script>
</body>
</html>
