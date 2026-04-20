<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Choix du joueur</title>
    <link rel="stylesheet" href="style_choixJoueur.css?v=2" />

</head>
<body>
    <div class="container">
    <h1>Choisissez votre camp</h1>

    <div class="buttons">
    <form action="puissance4.php" method="get" target="_blank">
        <input type="hidden" name="joueur" value="R" />
        <button type="submit">Jouer en Rouge</button>
    </form>

    <form action="puissance4.php" method="get" target="_blank">
        <input type="hidden" name="joueur" value="J" />
        <button type="submit">Jouer en Jaune</button>
    </form>
    </div>
    </div>
</body>
</html>
