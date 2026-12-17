<?php
function liste_categories() {
    return Flight::db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll();
}
function categorie_par_id($id) {
    $req = Flight::db()->prepare('SELECT * FROM categorie WHERE id = ?');
    $req->execute([$id]);
    return $req->fetch();
}
