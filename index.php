<?php

require_once 'config.php';
require_once 'src/plantes.php';

$recherche = $_GET['recherche'] ?? '';
$categorieId = (int) ($_GET['categorie_id'] ?? 0);

$plantes = getPlantes($pdo, $recherche, $categorieId);

$categories = getCategories($pdo);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>FloraDesk Admin</title>
</head>

<body>

    <h1>Liste des plantes</h1>

    <a href="ajouter.php">Ajouter une plante</a>

    <?php if (($_GET['message'] ?? '') === 'ajout'): ?>
        <p style="color: green;">Plante ajoutée avec succès.</p>
    <?php endif; ?>

    <form method="GET">
        <input type="text" name="recherche" placeholder="Rechercher">

        <select name="categorie_id">
            <option value="0">Toutes les catégories</option>

            <?php foreach ($categories as $categorie): ?>

                <option value="<?= htmlspecialchars((string)$categorie['id']) ?>">
                    <?= htmlspecialchars($categorie['nom']) ?>
                </option>

            <?php endforeach; ?>
        </select>

        <button type="submit">Rechercher</button>
    </form>

    <table border="1">
        <tr>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Prix</th>
            <th>Stock</th>
        </tr>

        <?php foreach ($plantes as $plante): ?>

            <tr style="<?= $plante['stock'] <= $plante['seuil_alerte'] ? 'background: #ffcccc' : '' ?>">
                <td><?= htmlspecialchars($plante['nom']) ?></td>
                <td><?= htmlspecialchars($plante['categorie']) ?></td>
                <td><?= htmlspecialchars((string)$plante['prix_vente']) ?> DH</td>
                <td><?= htmlspecialchars((string)$plante['stock']) ?></td>
            </tr>

        <?php endforeach; ?>

    </table>

</body>

</html>