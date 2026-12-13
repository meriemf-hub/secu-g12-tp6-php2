<?php
    // Ce fichier contient seulement du PHP : il traite le formulaire de formDelete.php (vu dans le slide 58)

    // On reprend la session pour modifier le tableau $persons (vu dans le slide 76)
    session_start();

    // Accès direct sans formulaire : retour à l'accueil. Superglobale $_SERVER (vu dans le slide 76)
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: index.php");
        exit;
    }

    // Lecture du champ name="id" envoyé en POST : superglobale $_POST (vu dans le slide 76)
    $id = trim($_POST["id"] ?? "");

    // Récupération du tableau $persons depuis la session (vu dans le slide 76)
    $persons = $_SESSION["persons"] ?? [];

    // Nombre de lignes : count() (vu dans le slide 65)
    $lignes = count($persons);

    // ---------- Validation des données côté serveur (obligatoire) ----------
    $erreur = "";

    // Conditions if / elseif / else (vu dans le slide 67)
    if ($lignes == 0) {
        $erreur = "Le tableau est vide.";
    } elseif ($id == "" || !ctype_digit($id)) {
        // L'ID doit être un entier positif (opérateurs logiques || et ! vu dans le slide 66)
        $erreur = "Veuillez saisir un ID valide (nombre entier) !";
    } elseif ((int) $id < 1 || (int) $id > $lignes) {
        // Casting (int) (vu dans le slide 62) et opérateurs de comparaison < > (vu dans le slide 66)
        $erreur = "Aucune ligne ne porte l'ID " . $id . " !";
    }

    // En cas d'erreur : on renvoie vers formDelete.php avec le message en session (vu dans le slide 76)
    if ($erreur != "") {
        $_SESSION["erreur"] = $erreur;
        header("Location: formDelete.php");
        exit;
    }

    // Le numéro affiché commence à 1, alors que les indices du tableau commencent à 0 (vu dans les slides 63 et 66)
    $indice = (int) $id - 1;

    // array_splice() supprime 1 élément à la position $indice et renumérote les indices
    // fonction essentielle sur les tableaux (vu dans le slide 65)
    array_splice($persons, $indice, 1);

    // Sauvegarde du tableau modifié dans la session (vu dans le slide 76)
    $_SESSION["persons"] = $persons;

    // Redirection vers la page d'accueil : header('Location: index.php')
    header("Location: index.php");
    exit;
?>
