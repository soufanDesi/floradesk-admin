<?php
require_once 'config.php';
require_once 'src/plantes.php';

$categories = getCategories($pdo);

$erreurs = [];
$nom = '';
$prix = '';
$stock = '';
$seuil = '';
$categorieId = '';

function lireChamp($champ)
{
    $valeur = $_POST[$champ] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = lireChamp('nom');
    $prix = lireChamp('prix_vente');
    $stock = lireChamp('stock');
    $seuil = lireChamp('seuil_alerte');
    $categorieId = lireChamp('categorie_id');

    // Validation du nom
    if ($nom === '') {
        $erreurs[] = "Le nom est obligatoire.";
    }

    // Validation du prix
    if (!is_numeric($prix) || $prix <= 0) {
        $erreurs[] = "Le prix doit être supérieur à 0.";
    }

    // Validation du stock
    if (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
        $erreurs[] = "Le stock doit être un entier positif ou nul.";
    }

    // Validation du seuil
    if (filter_var($seuil, FILTER_VALIDATE_INT) === false || $seuil < 0) {
        $erreurs[] = "Le seuil doit être un entier positif ou nul.";
    }

    // Validation de la catégorie
    if (filter_var($categorieId, FILTER_VALIDATE_INT) === false ||
        !in_array($categorieId, array_column($categories, 'id'))) {
        $erreurs[] = "Choisissez une catégorie valide.";
    }

    // Ajouter si aucune erreur
    if (empty($erreurs)) {
        try {
            ajouterPlante($pdo, $nom, $prix, $stock, $seuil, $categorieId);

            header('Location: index.php?message=ajout');
            exit;
        } catch (PDOException $e) {
            $erreurs[] = "Impossible d'ajouter la plante. Vérifiez les valeurs.";
        }
    }
}
?>

<h1>Ajouter une plante</h1>

<a href="index.php">Retour à la liste</a>

<?php foreach ($erreurs as $erreur): ?>
    <p style="color: red;">
        <?= htmlspecialchars($erreur) ?>
    </p>
<?php endforeach; ?>

<form method="POST">

    <label>Nom</label>
    <input type="text" name="nom"
        value="<?= htmlspecialchars($nom) ?>">

    <label>Prix</label>
    <input type="number" step="0.01" name="prix_vente"
        value="<?= htmlspecialchars($prix) ?>">

    <label>Stock</label>
    <input type="number" name="stock"
        value="<?= htmlspecialchars($stock) ?>">

    <label>Seuil d'alerte</label>
    <input type="number" name="seuil_alerte"
        value="<?= htmlspecialchars($seuil) ?>">

    <select name="categorie_id">
        <option value="">Choisir une catégorie</option>

        <?php foreach ($categories as $categorie): ?>

            <option value="<?= htmlspecialchars((string)$categorie['id']) ?>"
                <?= $categorieId == $categorie['id'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($categorie['nom']) ?>

            </option>

        <?php endforeach; ?>
    </select>

    <button type="submit">Ajouter</button>

</form>