<?php
$joueur = $_POST['joueur'] ?? 'R';

$etat_initial = [
    "plateau" => array_fill(0, 6, array_fill(0, 7, "")),
    "joueur_actuel" => $joueur,
    "gagnant" => null,
    "etat" => "en cours"
];

file_put_contents("puissance4.json", json_encode($etat_initial, JSON_PRETTY_PRINT));

header("Location: puissance4.php?joueur=" . urlencode($joueur));
exit();
?>
