<?php
require_once __DIR__ . '/../config.php';
include_once __DIR__ .'/function.php';

$choix = $_POST['choix'] ?? '';
$places = (int) ($_POST['places'] ?? 0);
$message = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $activitesValides = ['html', 'css', 'algo', 'php'];

    if (!in_array($choix, $activitesValides, true)) {
        $erreur = "Cette activité n'existe pas.";
    } elseif ($places < 1 || $places > 3) {
        $erreur = "Vous pouvez réserver entre 1 et 3 places.";
    } else {
        $message = "Demande enregistrée : $places place(s) pour l'activité " . htmlspecialchars($choix) . ".";
    }
}
?>

<form action="" method="post">
    <label for="choix">Choisissez une activité</label>
    <select id="choix" name="choix">
        <option value="html" <?= $choix === 'html' ? 'selected' : '' ?>>HTML</option>
        <option value="css" <?= $choix === 'css' ? 'selected' : '' ?>>CSS</option>
        <option value="algo" <?= $choix === 'algo' ? 'selected' : '' ?>>Algo</option>
        <option value="php" <?= $choix === 'php' ? 'selected' : '' ?>>PHP</option>
    </select>
    <br>
    <label for="places">Nombre de places (3 maximum)</label>
    <input type="number" id="places" name="places" min="1" max="3" value="1" required>

    <button type="submit">Envoyer</button>
</form>

<?php if ($erreur !== ''): ?>
    <p><?= $erreur ?></p>
<?php elseif ($message !== ''): ?>
    <p><?= $message ?></p>
<?php endif; ?>