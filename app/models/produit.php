<?php
function tous_les_produits() {
    return Flight::db()->query('SELECT * FROM produit ORDER BY id')->fetchAll();
}
function produits_par_categorie($idCategorie) {
    $req = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
    $req->execute([$idCategorie]);
    return $req->fetchAll();
}
function derniers_produits($idCategorie, $limite) {
    $req = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
    $req->bindValue(1, (int)$idCategorie, PDO::PARAM_INT);
    $req->bindValue(2, (int)$limite, PDO::PARAM_INT);
    $req->execute();
    return $req->fetchAll();
}
function fiche_produit($id) {
    $req = Flight::db()->prepare('SELECT p.*, c.nom AS categorie_nom FROM produit p JOIN categorie c ON p.categorie_id = c.id WHERE p.id = ?');
    $req->execute([$id]);
    return $req->fetch();
}
function produits_similaires($id, $categorieId, $limite) {
    $req = Flight::db()->prepare('SELECT * FROM produit WHERE id != ? ORDER BY (categorie_id = ?) DESC, id DESC LIMIT ?');
    $req->bindValue(1, (int)$id, PDO::PARAM_INT);
    $req->bindValue(2, (int)$categorieId, PDO::PARAM_INT);
    $req->bindValue(3, (int)$limite, PDO::PARAM_INT);
    $req->execute();
    return $req->fetchAll();
}
