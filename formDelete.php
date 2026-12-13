<?php
    // Ouverture d'un script PHP (vu dans le slide 58)

    // On reprend la session pour lire un éventuel message d'erreur envoyé par deletePerson.php (vu dans le slide 76)
    session_start();

    // Message d'erreur vide par défaut (vu dans le slide 60)
    $erreur = "";

    // Condition if + isset() sur la superglobale $_SESSION (vu dans les slides 67 et 76)
    if (isset($_SESSION["erreur"])) {
        $erreur = $_SESSION["erreur"];

        // On supprime le message pour qu'il ne s'affiche qu'une seule fois
        unset($_SESSION["erreur"]);
    }

    // Nombre de lignes actuel, pour aider l'utilisateur : count() (vu dans le slide 65)
    $lignes = count($_SESSION["persons"] ?? []);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP6 - Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Supprimer une personne</h2>

        <?php
            // Affichage de l'erreur si elle existe (vu dans les slides 61 et 67)
            if ($erreur != "") {
                echo "<p class='form_error'>" . htmlspecialchars($erreur) . "</p>";
            }
        ?>

        <!-- Rappel du nombre de lignes avec echo (vu dans le slide 61) -->
        <p class="form_hint">Entrez le numéro (N°) de la ligne à supprimer (entre 1 et <?php echo $lignes; ?>).</p>

        <!-- Formulaire envoyé à deletePerson.php avec la méthode POST (vu dans le slide 6) -->
        <form action="deletePerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="id">ID:</label>
                <!-- name="id" sera la clé dans $_POST côté serveur (vu dans les slides 6 et 76) -->
                <input type="number" id="id" name="id" class="form_field" min="1">
            </div>

            <div class="form_buttons">
                <!-- Bouton Supprimer : envoie le formulaire à deletePerson.php -->
                <button type="submit" class="btn-form">Supprimer</button>
                <!-- Bouton Annuler : retour à index.php -->
                <a href="index.php" class="btn-form">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
