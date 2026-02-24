<?php
include 'connexion.php';

if (!$connexion) {
    die("Erreur connexion : " . mysqli_connect_error());
}

/* Récupération artistes */
$artiste = mysqli_query($connexion, "SELECT id_artistes, nom FROM artiste");
if (!$artiste) {
    die("Erreur requête artiste : " . mysqli_error($connexion));
}

/* Récupération catégories */
$categorie = mysqli_query($connexion, "SELECT id_categorie, nom_categorie FROM categorie");
if (!$categorie) {
    die("Erreur requête categorie : " . mysqli_error($connexion));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Oeuvre</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>

<div class="fixed-top mb-3">
    <?php include('menu.php'); ?>
</div>

<div class="container mt-5 pt-5">
    <h4 class="pt-3 mb-3 text-primary fw-bold">Ajouter une nouvelle Oeuvre</h4>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Oeuvre ajoutée avec succès !</div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_GET['msg'] ?? "Une erreur est survenue") ?>
        </div>
    <?php endif; ?>

    <form action="tr_ajouter_oeuvre.php" method="post">

        <div class="mb-3">
            <label class="form-label fw-bold">Nom de l'Oeuvre</label>
            <input type="text" class="form-control" name="nom_oeuvre" required>
        </div>
        <div class="mb-3">
                    <label class="form-label fw-bold">Année</label>
                    <input type="date" class="form-control" name="annee" required>
                </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Catégorie</label>
            <select name="id_categorie" class="form-control" required>
                <option value="">-- Choisir une catégorie --</option>
                <?php while ($c = mysqli_fetch_assoc($categorie)) { ?>
                    <option value="<?= $c['id_categorie']; ?>">
                        <?= $c['nom_categorie']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

       
        <div class="mb-3">
            <label class="form-label fw-bold">Artiste</label>
            <select name="id_artistes" class="form-control" required>
                <option value="">-- Choisir un artiste --</option>
                <?php while ($a = mysqli_fetch_assoc($artiste)) { ?>
                    <option value="<?= $a['id_artistes']; ?>">
                        <?= $a['nom']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Ajouter l'Oeuvre
        </button>

    </form>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>