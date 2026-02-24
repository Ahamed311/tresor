<?php
$conn = mysqli_connect("localhost", "root", "", "tresor");

if (!$conn) {
    die("Erreur connexion : " . mysqli_connect_error());
}

$nom_oeuvre = $_POST['nom_oeuvre'];
$annee = $_POST['annee'];
$id_artistes = $_POST['id_artistes'];
$id_categorie = $_POST['id_categorie'];

/* Sécurité minimale */
if (empty($nom_oeuvre) || empty($annee) || empty($id_artistes) || empty($id_categorie)) {
    header("Location: ajouter_oeuvre.php?error=1&msg=Champs obligatoires manquants");
    exit;
}

$sql = "INSERT INTO oeuvre (nom_oeuvre, annee, id_artistes, id_categorie)
        VALUES ('$nom_oeuvre', '$annee', '$id_artistes', '$id_categorie')";

if (mysqli_query($conn, $sql)) {
    header("Location: ajouter_oeuvre.php?success=1");
} else {
    $error = mysqli_error($conn);
    header("Location: ajouter_oeuvre.php?error=1&msg=" . urlencode($error));
}