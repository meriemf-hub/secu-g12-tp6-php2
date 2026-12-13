<?php
    // Ce fichier contient seulement du PHP : il traite le formulaire de formAdd.php (vu dans le slide 58)

    // On reprend la session pour modifier le tableau $persons créé dans index.php (vu dans le slide 76)
    session_start();

    // Si on arrive ici sans passer par le formulaire (méthode autre que POST), on revient à l'accueil
    // Superglobale $_SERVER (vu dans le slide 76), condition if (vu dans le slide 67)
    if ($_SERVER["REQUEST_METHOD"] != "POST") {
        header("Location: index.php");
        exit;
    }

    // Lecture des données reçues avec la méthode POST : superglobale $_POST (vu dans le slide 76)
    // L'opérateur ?? donne "" si le champ n'a pas été envoyé ; trim() enlève les espaces au début et à la fin
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $points = trim($_POST["points"] ?? "");

    // ---------- Validation des données côté serveur (obligatoire) ----------
    // Variable qui contiendra le message d'erreur (vu dans le slide 60)
    $erreur = "";

    // Conditions if / elseif (vu dans le slide 67), opérateur logique || (vu dans le slide 66)
    if ($nom == "" || $prenom == "" || $points == "") {
        $erreur = "Veuillez remplir tous les champs !";
    } elseif (!ctype_digit($points)) {
        // ctype_digit() vérifie que les points ne contiennent que des chiffres (entier positif)
        $erreur = "Les points doivent être un nombre entier positif !";
    }

    // En cas d'erreur, on renvoie l'utilisateur vers le formulaire avec le message (vu dans le slide 67)
    if ($erreur != "") {
        // On transmet l'erreur à formAdd.php grâce à la session (vu dans le slide 76)
        $_SESSION["erreur"] = $erreur;
        header("Location: formAdd.php");
        exit;
    }

    // On récupère le tableau $persons de la session (vu dans le slide 76)
    // Si la session n'existe pas encore, on part d'un tableau vide (tableau indexé, vu dans le slide 63)
    $persons = $_SESSION["persons"] ?? [];

    // Ajout de la nouvelle personne à la fin du tableau : tableau associatif (vu dans le slide 64)
    // (int) convertit le texte des points en entier : casting (vu dans le slide 62)
    $persons[] = [
        "nom" => $nom,
        "prenom" => $prenom,
        "points" => (int) $points
    ];

    // On sauvegarde le tableau modifié dans la session (vu dans le slide 76)
    $_SESSION["persons"] = $persons;

    // Redirection vers la page d'accueil, comme demandé : header('Location: index.php')
    header("Location: index.php");
    exit;
?>
