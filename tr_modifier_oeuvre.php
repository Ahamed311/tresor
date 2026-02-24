<?php
include 'connexion.php';

if (isset($_POST['modifier'])) {

    $id = $_POST['id_oeuvre'];
    echo "ID de l'oeuvre : " . $id . "<br>"; // Debug: Vérification de l'ID reçu
    $nom = mysqli_real_escape_string($connexion, $_POST['nom_oeuvre']);
       
        $sql = "UPDATE oeuvre SET nom_oeuvre='$nom' WHERE id_oeuvre=$id";
    } 
    if (mysqli_query($connexion, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>