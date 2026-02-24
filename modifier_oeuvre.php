<?php

include 'connexion.php';

// 1. Récupération des données actuelles du marché
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($connexion, $_GET['id']);
    $query = "SELECT * FROM oeuvre WHERE id_oeuvre = '$id'";
    $resultat = mysqli_query($connexion, $query);
    $oeuvre = mysqli_fetch_assoc($resultat);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'Oeuvre</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'menu.php'; ?>

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                <h3>Modifier les informations de l'oeuvre</h3>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" action="tr_modifier_oeuvre.php">
                    <input type="hidden" name="id_oeuvre" value="<?php echo $oeuvre['id_oeuvre']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nom de l'Oeuvre</label>
                        <input type="text" name="nom_oeuvre" class="form-control" value="<?php echo $oeuvre['nom_oeuvre']; ?>" required>
                    </div>
                    <button type="submit" name="modifier" class="btn btn-success w-100">Enregistrer les modifications</button>
                    <a href="index.php" class="btn btn-secondary w-100 mt-2">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
