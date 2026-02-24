<?php
include 'connexion.php';

// Récupération sécurisée de l'ID passé en paramètre GET
$id_oeuvre = (int) $_GET['id'];

echo "ID reçu : " . $id_oeuvre; // Debug: Vérification de l'ID reçu
if ($id_oeuvre > 0) {
    $requete = "DELETE FROM oeuvre WHERE id_oeuvre = $id_oeuvre";
    $execution = mysqli_query($connexion, $requete);

    if ($execution) {
        header("location: index.php");
    } else {
        echo "Erreur lors de la suppression : " . mysqli_error($connexion);
    }
} else {
        echo "ID de marché invalide.";
}
?>
