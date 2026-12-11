<?php
require_once __DIR__ . '/../config.php';
include_once __DIR__ . '/../fragments/header.php';

echo "Ceci est le fichier html";

$participer = $_GET['participer'] ?? '';
$utilisateur = trim($_GET['utilisateur'] ?? '');
?>

<form action="" method="get">
    <label for="utilisateur">Votre identifiant</label>
    <input type="text" id="utilisateur" name="utilisateur" value="<?= htmlspecialchars($utilisateur) ?>" required>
    <input type="hidden" name="participer" value="algo">
    <button type="submit">Demander à participer</button>
</form>

<?php if ($participer === 'algo' && $utilisateur !== ''): ?>
    <p>Demande enregistrée pour : <?= htmlspecialchars($utilisateur) ?></p>
<?php endif; ?>

<?php include_once __DIR__ . '/../fragments/footer.php'; ?>