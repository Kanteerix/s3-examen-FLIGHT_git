<?php
require 'vendor/autoload.php';

$pdo = new PDO('sqlite:livraison.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

Flight::route('GET /tournees/nouvelle', function () use ($pdo) {
    Flight::render('formulaire', [
        'motos'    => $pdo->query('SELECT * FROM moto')->fetchAll(PDO::FETCH_ASSOC),
        'livreurs' => $pdo->query('SELECT * FROM livreur')->fetchAll(PDO::FETCH_ASSOC),
        'depots'   => $pdo->query('SELECT * FROM depot')->fetchAll(PDO::FETCH_ASSOC),
        'zones'    => $pdo->query('SELECT * FROM zone')->fetchAll(PDO::FETCH_ASSOC),
    ]);
});

Flight::route('POST /tournees/ajouter', function () {
    var_dump(Flight::request()->data->getData()); // a remplacer par l'INSERT
});

Flight::start();