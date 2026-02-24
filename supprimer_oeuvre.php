<?php
include 'connexion.php';

// Récupération sécurisée de l'ID passé en paramètre GET
$oeuvre_id = (int) $_GET['id'];

echo "ID reçu : " . $oeuvre_id; // Debug: Vérification de l'ID reçu
if ($oeuvre_id > 0) {
    $requete = "DELETE FROM oeuvre WHERE id_oeuvre = $oeuvre_id";
    $execution = mysqli_query($connexion, $requete);

    if ($execution) {
        header("location: index.php?delete=1");
    } else {
        echo "Erreur lors de la suppression : " . mysqli_error($connexion);
    }
} else {
        echo "ID de l'oeuvre invalide.";
}
?>
