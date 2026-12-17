<?php
function tous_les_produits(): array {
    return Flight::db()->query('SELECT produit.*, categorie.nom AS categorie_nom FROM produit JOIN categorie ON categorie.id = produit.categorie_id ORDER BY produit.id')->fetchAll();
}
function produits_par_categorie($idCategorie): array {
    $sql = Flight::db()->prepare('SELECT produit.*, categorie.nom AS categorie_nom FROM produit JOIN categorie ON categorie.id = produit.categorie_id WHERE produit.categorie_id = ? ORDER BY produit.id');
    $sql->execute([(int)$idCategorie]); return $sql->fetchAll();
}
function derniers_produits($idCategorie, $limite = 3): array {
    $sql = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
    $sql->bindValue(1, (int)$idCategorie, PDO::PARAM_INT); $sql->bindValue(2, (int)$limite, PDO::PARAM_INT); $sql->execute(); return $sql->fetchAll();
}
function fiche_produit($id): ?array {
    $sql = Flight::db()->prepare('SELECT produit.*, categorie.nom AS categorie_nom FROM produit JOIN categorie ON categorie.id = produit.categorie_id WHERE produit.id = ?');
    $sql->execute([(int)$id]); return $sql->fetch() ?: null;
}
function produits_similaires($id, $categorieId, $limite = 3): array {
    $sql = Flight::db()->prepare('SELECT * FROM produit WHERE id <> ? ORDER BY (categorie_id = ?) DESC, id LIMIT ?');
    $sql->bindValue(1, (int)$id, PDO::PARAM_INT); $sql->bindValue(2, (int)$categorieId, PDO::PARAM_INT); $sql->bindValue(3, (int)$limite, PDO::PARAM_INT); $sql->execute(); return $sql->fetchAll();
}
