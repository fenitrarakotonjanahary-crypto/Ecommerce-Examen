<?php
function liste_categories()
{
    return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
}

function categorie_par_id($id)
{
    $requete = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $requete->execute([$id]);
    return $requete->fetch() ?: null;
}
