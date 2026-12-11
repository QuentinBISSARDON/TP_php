<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP_PHP</title>
</head>
<body>
    <h1>placeholder</h1>
        <nav>
        <a href="<?php echo BASE_URL; ?>index.php">Toutes les activités</a>
        <a href="<?php echo BASE_URL; ?>index.php?jour=1">Jour 1</a>
        <a href="<?php echo BASE_URL; ?>index.php?jour=2">Jour 2</a>
        <a href="<?= BASE_URL ?>index.php?dispo=1">places libres</a>
    </nav>
</body>
</html>