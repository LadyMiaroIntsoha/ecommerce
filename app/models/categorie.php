<?php
function liste_categories(): array {
    return Flight::db()->query('SELECT id, nom FROM categorie ORDER BY id')->fetchAll();
}

function categorie_par_id(int $id): ?array {
    $st = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}