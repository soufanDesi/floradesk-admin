<?php

function getPlantes($pdo, $recherche, $categorieId)
{
    $sql = "SELECT plante.*, categorie.nom AS categorie
            FROM plante
            INNER JOIN categorie
            ON plante.categorie_id = categorie.id
            WHERE plante.nom LIKE ?
            AND (? = 0 OR plante.categorie_id = ?)
            ORDER BY plante.nom ASC";

    $resultat = $pdo->prepare($sql);

    $resultat->execute(["%" . $recherche . "%", $categorieId, $categorieId]);

    return $resultat->fetchAll(PDO::FETCH_ASSOC);
}

function getCategories($pdo)
{
    $sql = "SELECT * FROM categorie";
    $resultat = $pdo->query($sql);
    return $resultat->fetchAll(PDO::FETCH_ASSOC);
}

function rechercherPlantes($pdo, $recherche)
{
    $sql = "SELECT * FROM plante WHERE nom LIKE ?";

    $resultat = $pdo->prepare($sql);

    $resultat->execute(["%" . $recherche . "%"]);

    return $resultat->fetchAll(PDO::FETCH_ASSOC);
}


function ajouterPlante($pdo, $nom, $prix, $stock, $seuil, $categorieId)
{
    $sql = "INSERT INTO plante (nom, prix_vente, stock, seuil_alerte, categorie_id)
            VALUES (?, ?, ?, ?, ?)";

    $resultat = $pdo->prepare($sql);

    return $resultat->execute([$nom, $prix, $stock, $seuil, $categorieId]);
}
