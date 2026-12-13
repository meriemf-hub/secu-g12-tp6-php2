<?php
    // Ouverture d'un script PHP (vu dans le slide 58)

    // On reprend la session pour lire un éventuel message d'erreur envoyé par addPerson.php (vu dans le slide 76)
    session_start();

    // Message d'erreur vide par défaut : variable de type chaîne (vu dans le slide 60)
    $erreur = "";

    // Condition if + isset() : y a-t-il une erreur en session ? (vu dans les slides 67 et 76)
    if (isset($_SESSION["erreur"])) {
        $erreur = $_SESSION["erreur"];

        // On supprime le message pour qu'il ne s'affiche qu'une seule fois
        unset($_SESSION["erreur"]);
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP6 - Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Ajouter une personne</h2>

        <?php
            // Condition if : on affiche l'erreur seulement si elle n'est pas vide (vu dans le slide 67)
            // Opérateur de comparaison != (vu dans le slide 66)
            if ($erreur != "") {
                // echo + concaténation (vu dans les slides 61 et 66)
                echo "<p class='form_error'>" . htmlspecialchars($erreur) . "</p>";
            }
        ?>

        <!-- Formulaire : les données sont envoyées à addPerson.php avec la méthode POST (vu dans le slide 6) -->
        <form action="addPerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="nom">Nom:</label>
                <!-- L'attribut name="nom" sera la clé dans $_POST côté serveur (vu dans les slides 6 et 76) -->
                <input type="text" id="nom" name="nom" class="form_field">
            </div>
            <div class="form_group">
                <label class="form_label" for="prenom">Prénom:</label>
                <input type="text" id="prenom" name="prenom" class="form_field">
            </div>
            <div class="form_group">
                <label class="form_label" for="points">Points:</label>
                <input type="number" id="points" name="points" class="form_field" min="0">
            </div>

            <div class="form_buttons">
                <!-- Bouton Ajouter : envoie le formulaire à addPerson.php -->
                <button type="submit" class="btn-form">Ajouter</button>
                <!-- Bouton Annuler : retour à index.php sans rien envoyer -->
                <a href="index.php" class="btn-form">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
