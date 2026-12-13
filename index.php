<?php
    // Ici on ouvre un script PHP avec la balise php ouvrante (vu dans le slide 58)
    // Les commentaires sur une ligne commencent par // (vu dans le slide 59)

    // On démarre (ou on reprend) la session pour pouvoir utiliser la superglobale $_SESSION
    // dans toutes les pages (formAdd.php, addPerson.php, deletePerson.php, ...) (vu dans le slide 76)
    session_start();

    // Condition if / else (vu dans le slide 67)
    // isset() vérifie si la variable existe déjà dans la session
    if (isset($_SESSION["persons"])) {
        // La session existe déjà : on récupère le tableau modifié par les autres pages
        // Superglobale $_SESSION (vu dans le slide 76)
        $persons = $_SESSION["persons"];
    } else {
        // Première visite : déclaration du tableau $persons (demandé par l'énoncé)
        // Tableau indexé dont chaque case est un tableau associatif nom / prenom / points (vu dans les slides 63 et 64)
        $persons = [
            ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
            ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
            ["nom" => "nom3", "prenom" => "prenom3", "points" => 15]
        ];

        // On sauvegarde le tableau dans la session pour qu'il puisse être modifié dans une autre page (vu dans le slide 76)
        $_SESSION["persons"] = $persons;
    }

    // Nombre de lignes : fonction essentielle count() (vu dans le slide 65)
    $lignes = count($persons);

    // Total des points : déclaration et initialisation d'une variable (vu dans le slide 60)
    $points = 0;

    // Boucle foreach pour parcourir le tableau $persons (vu dans le slide 69)
    foreach ($persons as $person) {
        // Affectation combinée += (vu dans le slide 66)
        $points += $person["points"];
    }

    // On garde aussi $lignes et $points en session, pour dataJson.php (vu dans le slide 76)
    $_SESSION["lignes"] = $lignes;
    $_SESSION["points"] = $points;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP6 - PHP (part 2)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Le code PHP peut être mélangé avec du HTML (vu dans le slide 58) -->
    <div id="table_container">

        <!-- Mêmes id et classes que dans le TP4 (exigé par l'énoncé) -->
        <table id="persons_table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Points</th>
                    <th>Select</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    // Boucle foreach avec la clé $i (indice) => valeur $person (vu dans le slide 69)
                    foreach ($persons as $i => $person) {

                        // Le numéro de ligne est calculé dynamiquement à partir de l'indice (vu dans le slide 66)
                        $num = $i + 1;

                        // htmlspecialchars() est une fonction native qui protège l'affichage
                        // des caractères spéciaux saisis par l'utilisateur (fonctions natives, vu dans le slide 57)
                        $nom = htmlspecialchars($person["nom"]);
                        $prenom = htmlspecialchars($person["prenom"]);

                        // Affichage d'une ligne avec echo et la concaténation "." (vu dans les slides 61 et 66)
                        // Les lignes ont la classe row, les colonnes : col_number, col_text, col_text, col_number, col_chkbox
                        echo "<tr class='row'>";
                        echo "<td class='col_number'>" . $num . "</td>";
                        echo "<td class='col_text'>" . $nom . "</td>";
                        echo "<td class='col_text'>" . $prenom . "</td>";
                        echo "<td class='col_number'>" . $person["points"] . "</td>";
                        echo "<td class='col_chkbox'><input type='checkbox'></td>";
                        echo "</tr>";
                    }
                ?>
            </tbody>
        </table>

        <!-- Espace résumé : id p1 (nombre de lignes) et id p3 (total des points) -->
        <div id="container_summary">
            <!-- echo affiche la valeur d'une variable (vu dans le slide 61) -->
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $points; ?></p>
        </div>

        <!-- Boutons de contrôle : chaque bouton envoie un formulaire vers la page qui le traite (vu dans le slide 6) -->
        <div id="container_btn">
            <form action="dataJson.php" method="get">
                <button type="submit" id="btn_console" class="btn-consol">Console Tableau</button>
            </form>
            <form action="formDelete.php" method="get">
                <button type="submit" id="btn_del" class="btn-del">Supprimer</button>
            </form>
            <form action="formAdd.php" method="get">
                <button type="submit" id="btn_add" class="btn-add">Ajouter</button>
            </form>
        </div>

    </div>
</body>
</html>
