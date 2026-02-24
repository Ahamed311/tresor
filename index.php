<?php
include "connexion.php";

// Récupérer toutes les oeuvres
$requete = "SELECT o.id_oeuvre,o.nom_oeuvre,o.description,o.annee,o.id_categorie,o.id_artistes, c.nom_categorie, a.nom
            FROM oeuvre o
            LEFT JOIN categorie c ON o.id_categorie = c.id_categorie
            LEFT JOIN artiste a ON o.id_artistes = a.id_artistes
            ORDER BY o.annee DESC";

// Exécuter la requête
$execution = mysqli_query($connexion, $requete);
// Vérifier si la requête a échoué
if (!$execution) {
    die("Erreur dans la requête SQL : " . mysqli_error($connexion));
}


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Liste des Oeuvres</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include("menu.php"); ?>
    </div>

    <div class="container mt-5 pt-5">
        <h3 class="pt-3 mb-3 text-primary fw-bold">Liste de toutes les oeuvres</h3>

        <!-- Alerte de succès pour suppression -->
        <?php if (isset($_GET['delete'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            Oeuvre supprimée avec succès !
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <table class="table table-bordered table-hover mt-3">
            <thead class="table-primary">
                <tr>
                    <th>oeuvre</th>
                    <th>Auteur</th>
                    <th>Annee</th>
                    <th>Categorie</th>
                   <th colspan="2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($oeuvre = mysqli_fetch_assoc($execution)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($oeuvre['nom_oeuvre']); ?></td>
                    <td><?php echo htmlspecialchars($oeuvre['nom']); ?></td>
                    <td><?php echo htmlspecialchars($oeuvre['annee']); ?></td>
                    <td><?php echo htmlspecialchars($oeuvre['nom_categorie']); ?></td>

                     <td>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="modifier_oeuvre.php?id=<?php echo $oeuvre['id_oeuvre']; ?>"
                           class="btn btn-warning btn-sm">
                            Modifier
                        </a>
                         <a href="tr_supprimer_oeuvre.php?id=<?php echo $oeuvre['id_oeuvre']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Voulez-vous supprimer cette oeuvre ?')">
                            Supprimer
                        </a>
                    </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
?>
