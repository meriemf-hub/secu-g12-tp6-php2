<?php
    // Ouverture d'un script PHP (vu dans le slide 58)

    // On reprend la session pour lire $persons, $lignes et $points (vu dans le slide 76)
    session_start();

    // Si la session n'a pas encore été créée par index.php, on y retourne d'abord (vu dans les slides 67 et 76)
    if (!isset($_SESSION["persons"])) {
        header("Location: index.php");
        exit;
    }

    // Lecture des 3 variables depuis la superglobale $_SESSION (vu dans le slide 76)
    $persons = $_SESSION["persons"];

    // Recalcul du nombre de lignes avec count() (vu dans le slide 65)
    $lignes = count($persons);

    // Recalcul du total des points avec une boucle foreach (vu dans les slides 60, 66 et 69)
    $points = 0;
    foreach ($persons as $person) {
        $points += $person["points"];
    }

    // Tableau associatif qui regroupe les 3 variables (vu dans le slide 64)
    $data = [
        "data" => $persons,
        "lignes" => $lignes,
        "points" => $points
    ];

    // json_encode() est une fonction native qui transforme le tableau en texte JSON (fonctions natives, vu dans le slide 57)
    // JSON_UNESCAPED_UNICODE garde les accents lisibles (é, è, ...)
    // JSON_INVALID_UTF8_SUBSTITUTE évite un JSON vide si un texte saisi n'est pas en UTF-8
    // L'opérateur | combine les deux options (vu dans le slide 66)
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP6 - Console Tableau (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page json_page">
        <h2>dataJson.php</h2>

        <!-- Affichage du JSON avec echo ; htmlspecialchars() protège l'affichage (vu dans les slides 57 et 61) -->
        <p id="json_content"><?php echo htmlspecialchars($json); ?></p>

        <div class="form_buttons">
            <!-- Bouton Retour : revient à index.php -->
            <a href="index.php" class="btn-form">Retour</a>
        </div>
    </div>
</body>
</html>
