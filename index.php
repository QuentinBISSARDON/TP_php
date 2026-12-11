<?php
require_once 'config.php';
include_once 'donnees.php';
include_once 'fonctions.php';

$jour = $_GET['jour'] ?? '';
$dispo = $_GET['dispo'] ?? '';
$recherche = trim($_GET['search'] ?? '');
$matiereFiltre = [];
$messageFiltre = '';

if ($jour === '' || $jour === '1' || $jour === '2') {
    foreach ($cours as $exercice) {
        $jourCorrect = ($jour === '' || (int) $jour === $exercice['jour']);
        $placesDispo = ($dispo !== '1' || placesRestantes($exercice) > 0);
        $Recherche = correspondRecherche($exercice, $recherche);

        if ($jourCorrect && $placesDispo && $Recherche) {
            $matiereFiltre[] = $exercice;
        }
    }

    if (count($matiereFiltre) === 0) {
        $messageFiltre = "Il n'y a aucun exercice pour ces filtres";
    }
} else {
    $messageFiltre = "Ce jour n'existe pas dans les filtres";
}

include_once 'fragments/header.php';
?>

<form action="" method="get">
    <label for="search">Barre de recherche</label>
    <input type="text" id="search" name="search" value="<?= ($recherche) ?>">
    <?php if ($jour !== ''): ?>
        <input type="hidden" name="jour" value="<?= ($jour) ?>">
    <?php endif; ?>
    <?php if ($dispo !== ''): ?>
        <input type="hidden" name="dispo" value="<?= ($dispo) ?>">
    <?php endif; ?>
    <input type="submit" value="Rechercher">
</form>

<?php if ($messageFiltre !== ''): ?>
    <p><?= $messageFiltre ?></p>
<?php else: ?>
    <ul>
        <?php foreach ($matiereFiltre as $matiere): ?>
            <li>
                <?= $matiere['titre'] ?> - jour <?= $matiere['jour'] ?> :
                <?= placesRestantes($matiere) ?> places - <?= status($matiere) ?> -
                <a href="<?= BASE_URL . $matiere['fichier'] ?>">aller à l'activité</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php include_once 'fragments/footer.php'; ?>