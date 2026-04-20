<?php
$joueur_page = $_GET["joueur"] ?? null;

if (!in_array($joueur_page, ["R", "J"])) {
    echo "Erreur : joueur non spécifié. Utilisez ?joueur=R ou ?joueur=J dans l’URL.";
    exit;
}

$donnees = json_decode(file_get_contents("puissance4.json"), true);

$plateau = $donnees["plateau"];
$joueur_actuel = $donnees["joueur_actuel"];
$couleur_joueur = $joueur_page === "R" ? "Rouge" : ($joueur_page === "J" ? "Jaune" : "Inconnu");
$gagnant = $donnees["gagnant"];
$etat = $donnees["etat"];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Puissance 4</title>
    <link rel="stylesheet" href="style_puissance4.css?v=3">
    <script src="puissance4.js" defer></script>
</head>
<body>

    <h1>Puissance 4</h1>

    <div class="couleur-joueur">
        <span class="pastille <?= $joueur_page ?>"></span>
        <span>Vous êtes <?= htmlspecialchars($couleur_joueur) ?></span>
    </div>

<?php if ($gagnant): ?>
    <?php
        $couleurTexteGagnant = $gagnant === "R" ? "red" : "#ffd60a";
        $nomGagnant = $gagnant === "R" ? "Rouge" : "Jaune";
    ?>
    <h2 style="color: <?= $couleurTexteGagnant ?>;">
        Le joueur <?= $nomGagnant ?> a gagné !
    </h2>
    <?php elseif ($etat === "en cours"): ?>
        <?php
            $couleurTexte = $joueur_actuel === "R" ? "rouge" : "jaune";
            $nomCouleur = $joueur_actuel === "R" ? "Rouge" : "Jaune";
        ?>
        <!-- <h2 class="tour <?= $couleurTexte ?>">Tour du joueur <?= $nomCouleur ?></h2> -->
        <h2 class="tour <?= $couleurTexte ?>" style="color: <?= $couleurTexte === 'rouge' ? 'red' : '#ffd60a' ?>;">
        Tour du joueur <?= $nomCouleur ?>
        </h2>

    <?php else: ?>
        <h2>Match nul</h2>
    <?php endif; ?>

    <!-- <form method="POST" action="jouer.php?joueur=<?= $joueur_page ?>">
        <?php for ($col = 0; $col < 7; $col++): ?>
            <button type="submit" name="colonne" value="<?= $col ?>">Col <?= $col + 1 ?></button>
        <?php endfor; ?>
    </form> -->

    <table id="plateau">
        <?php for ($ligne = 0; $ligne < 6; $ligne++): ?>
            <tr>
                <?php for ($col = 0; $col < 7; $col++): ?>
                    <td data-value="<?= htmlspecialchars($plateau[$ligne][$col]) ?>" data-col="<?= $col ?>"></td>
                <?php endfor; ?>
            </tr>
        <?php endfor; ?>
    </table>


    <form method="POST" action="newPartie.php">
        <input type="hidden" name="joueur" value="<?= htmlspecialchars($joueur_page) ?>">
        <button type="submit">Rejouer</button>
    </form>

</body>
</html>
