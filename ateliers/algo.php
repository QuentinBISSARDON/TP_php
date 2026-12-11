<?php
require_once __DIR__ . '/../config.php';
include_once __DIR__ . '/../fragments/header.php';

echo "Ceci est le fichier algo";

$participer = $_GET['participer'] ?? '';
$utilisateur = trim($_GET['utilisateur'] ?? '');
?>

<form action="" method="get">
<button><nav><a href="participation.php"></a>Demander a participer</nav></button>

<?php include_once __DIR__ . '/../fragments/footer.php'; ?>