<?php

$joueur_page = $_GET["joueur"] ?? null;

if (!in_array($joueur_page, ["R", "J"])) {
    header("Location: puissance4.php");
    exit;
}

if (!isset($_POST["colonne"])) {
    header("Location: puissance4.php");
    exit;
}

$colonne = (int)$_POST["colonne"];
$donnees = json_decode(file_get_contents("puissance4.json"), true);
$plateau = $donnees["plateau"];
$joueur = $donnees["joueur_actuel"];
$etat = $donnees["etat"];
$gagnant = $donnees["gagnant"];

// Est ce que c'est au tour du joueur qui fait la requete de jouer
if ($joueur !== $joueur_page) {
    header("Location: puissance4.php?joueur=" . $joueur_page);
    exit;
}

if ($etat !== "en cours" || $gagnant) {
    header("Location: puissance4.php?joueur=" . $joueur_page);
    exit;
}

for ($ligne = 5; $ligne >= 0; $ligne--) {
    if ($plateau[$ligne][$colonne] === "") {
        $plateau[$ligne][$colonne] = $joueur;

        // Verification de victoire
        if (verifierGagnant($plateau, $ligne, $colonne, $joueur)) {
            $donnees["gagnant"] = $joueur;
            $donnees["etat"] = "termine";
        } else {
            // verif plateau plein
            $plein = true;
            foreach ($plateau[0] as $cellule) {
                if ($cellule === "") {
                    $plein = false;
                    break;
                }
            }
            if ($plein) {
                $donnees["etat"] = "termine";
            } else {
                $donnees["joueur_actuel"] = ($joueur === "R") ? "J" : "R";
            }
        }

        break;
    }
}

// MAJ du plateau
$donnees["plateau"] = $plateau;
file_put_contents("puissance4.json", json_encode($donnees, JSON_PRETTY_PRINT));

header("Location: puissance4.php?joueur=" . $joueur_page);

exit;

// ---------- Fonction pour verifier s'il y a un gagnant ---------- //
function verifierGagnant($plateau, $ligne, $col, $joueur) {
    return (
        compterAlignes($plateau, $ligne, $col, 0, 1, $joueur) >= 4 ||
        compterAlignes($plateau, $ligne, $col, 1, 0, $joueur) >= 4 ||
        compterAlignes($plateau, $ligne, $col, 1, 1, $joueur) >= 4 ||
        compterAlignes($plateau, $ligne, $col, 1, -1, $joueur) >= 4
    );
}

function compterAlignes($plateau, $ligne, $col, $deltaL, $deltaC, $joueur) {
    $total = 1;
    foreach ([1, -1] as $sens) {
        $l = $ligne + $deltaL * $sens;
        $c = $col + $deltaC * $sens;
        while (isset($plateau[$l][$c]) && $plateau[$l][$c] === $joueur) {
            $total++;
            $l += $deltaL * $sens;
            $c += $deltaC * $sens;
        }
    }
    return $total;
}
