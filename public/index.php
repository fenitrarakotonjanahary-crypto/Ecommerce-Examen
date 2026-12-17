<?php
require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

foreach (glob(__DIR__ . '/../app/models/*.php') as $fichier) {
    require_once $fichier;
}
require_once __DIR__ . '/../app/helpers.php';

Flight::route('/', function () {
    $nouveautes = [];
    foreach (liste_categories() as $categorie) {
        $nouveautes[] = ['categorie' => $categorie, 'produits' => derniers_produits($categorie['id'], 3)];
    }
    page('home', ['titre' => 'Accueil', 'menu' => 'accueil', 'nouveautes' => $nouveautes]);
});

Flight::route('/produits', function () {
    page('produits', [
        'titre' => 'Produits',
        'menu' => 'produits',
        'produits' => tous_les_produits(),
        'active' => null,
    ]);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = categorie_par_id($id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    page('produits', [
        'titre' => $categorie['nom'],
        'menu' => 'cat-' . $categorie['id'],
        'produits' => produits_par_categorie($id),
        'active' => $categorie,
    ]);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    $autres = produits_similaires($id, $produit['categorie_id'], 3);
    page('fiche', ['titre' => $produit['nom'], 'menu' => 'produits', 'produit' => $produit, 'autres' => $autres]);
});

Flight::start();
