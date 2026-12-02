<?php require_once __DIR__ . '/../Xss.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="/../../../public/script.js"></script>
    <title><?= e($titre) ?></title>
</head>
<body>
    <?php require __DIR__ . '/header.php'; ?>
    <main>
        <?= $contenu ?>
    </main>
    <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
