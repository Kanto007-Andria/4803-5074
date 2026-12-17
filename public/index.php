<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
Flight::route('/', function () {
    Flight::render('home', ['categories' => liste_categories()]);
});

Flight::route('/produits', function () {
    Flight::render('produits', ['categories' => liste_categories(), 'produits' => tous_les_produits(), 'activeCategory' => null]);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = categorie_par_id($id);
    if (!$categorie) { Flight::notFound(); return; }
    Flight::render('produits', ['categories' => liste_categories(), 'produits' => produits_par_categorie($id), 'activeCategory' => (int)$id]);
});


Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) { Flight::notFound(); return; }
    Flight::render('fiche', ['produit' => $produit, 'autres' => produits_similaires($id, $produit['categorie_id'], 3)]);
});
Flight::start();

