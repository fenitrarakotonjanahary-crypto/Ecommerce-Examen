<?php
function h($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function prix($montant)
{
    return '$' . number_format($montant, 2, '.', '');
}

function page($vue, $donnees = [])
{
    $categories = liste_categories();
    $menu = $donnees['menu'] ?? '';
    Flight::render('partials/header', ['categories' => $categories, 'menu' => $menu], 'header');
    Flight::render('partials/footer', ['categories' => $categories], 'footer');
    Flight::render($vue, $donnees + ['categories' => $categories], 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Accueil']);
}
