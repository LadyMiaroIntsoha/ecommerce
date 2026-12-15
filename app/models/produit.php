<?php
function produits_par_categorie(int $idCategorie): array {
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $st->execute([$idCategorie]);
    return $st->fetchAll();
}
function produit_par_id(int $id): ?array {
    $st = Flight::db()->prepare(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produit p JOIN categorie c ON c.id = p.categorie_id
         WHERE p.id = ?'
    );
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
function tous_les_produits(): array {
    return Flight::db()->query(
        'SELECT p.*, c.nom AS categorie_nom
         FROM produit p JOIN categorie c ON c.id = p.categorie_id
         ORDER BY p.id DESC'
    )->fetchAll();
}

function ajouter_produit(string $nom, float $prix, ?string $description, int $note, ?string $photo, int $categorieId): int {
    $st = Flight::db()->prepare(
        'INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $st->execute([$nom, $prix, $description, $note, $photo, $categorieId]);
    return (int) Flight::db()->lastInsertId();
}

function modifier_produit(int $id, string $nom, float $prix, ?string $description, int $note, ?string $photo, int $categorieId): void {
    // COALESCE : si $photo est NULL, on garde la photo actuelle
    $st = Flight::db()->prepare(
        'UPDATE produit
         SET nom = ?, prix = ?, description = ?, note = ?, photo = COALESCE(?, photo), categorie_id = ?
         WHERE id = ?'
    );
    $st->execute([$nom, $prix, $description, $note, $photo, $categorieId, $id]);
}