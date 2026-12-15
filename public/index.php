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

// Les photos de test sont dans /assets/images, celles ajoutées via le backoffice dans /uploads
function photo_url(?string $photo): string {
    if (!$photo) return '/assets/images/logo.png';
    return is_file(__DIR__ . '/uploads/' . $photo) ? '/uploads/' . $photo : '/assets/images/' . $photo;
}

// Lit et valide le formulaire produit. Retourne [données, erreurs, nom du fichier photo généré ou null]
function lire_formulaire_produit(): array {
    $d = [
        'nom'          => trim($_POST['nom'] ?? ''),
        'prix'         => $_POST['prix'] ?? '',
        'description'  => trim($_POST['description'] ?? ''),
        'note'         => (int) ($_POST['note'] ?? 0),
        'categorie_id' => (int) ($_POST['categorie_id'] ?? 0),
    ];

    $erreurs = [];
    if ($d['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!is_numeric($d['prix']) || (float) $d['prix'] < 0) $erreurs[] = 'Le prix doit être un nombre positif.';
    if ($d['note'] < 1 || $d['note'] > 5) $erreurs[] = 'La note doit être entre 1 et 5.';
    if (!categorie_par_id($d['categorie_id'])) $erreurs[] = 'Catégorie invalide.';

    $photo = null;
    if (!empty($_FILES['photo']['name'])) {
        $f = $_FILES['photo'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $erreurs[] = "Échec de l'envoi de la photo.";
        } elseif (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            $erreurs[] = 'Format de photo non accepté (jpg, png, webp, gif).';
        } elseif ($f['size'] > 2 * 1024 * 1024) {
            $erreurs[] = 'La photo dépasse 2 Mo.';
        } else {
            $photo = bin2hex(random_bytes(8)) . '.' . $ext;
        }
    }
    return [$d, $erreurs, $photo];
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

Flight::route('GET /admin/produits', function () {
    page('admin/liste', ['produits' => tous_les_produits()], 'Backoffice - Produits');
});

Flight::route('GET /admin/produits/ajout', function () {
    page('admin/formulaire', ['categories' => liste_categories(), 'erreurs' => [], 'ancien' => []], 'Ajouter un produit');
});

Flight::route('POST /admin/produits/ajout', function () {
    [$d, $erreurs, $photo] = lire_formulaire_produit();

    if ($erreurs) {
        page('admin/formulaire', ['categories' => liste_categories(), 'erreurs' => $erreurs, 'ancien' => $_POST], 'Ajouter un produit');
        return;
    }

    if ($photo) move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/uploads/' . $photo);
    ajouter_produit($d['nom'], (float) $d['prix'], $d['description'], $d['note'], $photo, $d['categorie_id']);
    Flight::redirect('/admin/produits');
});

Flight::route('GET /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $p = produit_par_id((int) $id);
    if (!$p) { Flight::notFound(); return; }
    page('admin/formulaire', [
        'categories'    => liste_categories(),
        'erreurs'       => [],
        'ancien'        => $p,   // les clés (nom, prix, ...) correspondent aux champs du formulaire
        'action'        => "/admin/produits/$id/modifier",
        'titreForm'     => 'Modifier un produit',
        'bouton'        => 'Mettre à jour',
        'photoActuelle' => $p['photo'],
    ], 'Modifier ' . $p['nom']);
});

Flight::route('POST /admin/produits/@id:[0-9]+/modifier', function ($id) {
    $existant = produit_par_id((int) $id);
    if (!$existant) { Flight::notFound(); return; }

    [$d, $erreurs, $photo] = lire_formulaire_produit();

    if ($erreurs) {
        page('admin/formulaire', [
            'categories'    => liste_categories(),
            'erreurs'       => $erreurs,
            'ancien'        => $_POST,
            'action'        => "/admin/produits/$id/modifier",
            'titreForm'     => 'Modifier un produit',
            'bouton'        => 'Mettre à jour',
            'photoActuelle' => $existant['photo'],
        ], 'Modifier ' . $existant['nom']);
        return;
    }

    if ($photo) {
        move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/uploads/' . $photo);
        // supprime l'ancienne photo seulement si elle avait été envoyée via le backoffice
        $ancienne = __DIR__ . '/uploads/' . basename((string) $existant['photo']);
        if ($existant['photo'] && is_file($ancienne)) unlink($ancienne);
    }
    modifier_produit((int) $id, $d['nom'], (float) $d['prix'], $d['description'], $d['note'], $photo, $d['categorie_id']);
    Flight::redirect('/admin/produits');
});

Flight::start();