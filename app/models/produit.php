<?php
function produits_par_categorie(int $idCategorie): array {
    $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $st->execute([$idCategorie]);
    return $st->fetchAll();
}