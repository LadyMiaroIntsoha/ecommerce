<?php
require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/models/categorie.php';
require_once __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page(string $vue, array $donnees = [], string $titre = 'Boutique'): void {
   Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

Flight::route('/', function () {
    page('home', [], 'Accueil');
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $cat = categorie_par_id((int) $id);
    if (!$cat) { Flight::notFound(); return; }
    page('produits', ['categorie' => $cat, 'produits' => produits_par_categorie((int) $id)], $cat['nom']);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $p = produit_par_id((int) $id);
    if (!$p) { Flight::notFound(); return; }
    page('produit', ['produit' => $p], $p['nom']);
});

Flight::start();