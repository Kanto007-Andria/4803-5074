<?php
function liste_categories(): array {
    return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
}
function categorie_par_id($id): ?array {
    $sql = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $sql->execute([(int)$id]);
    return $sql->fetch() ?: null;
}
