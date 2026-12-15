<?php
declare(strict_types=1);

// Afficher les erreurs pendant le développement
ini_set('display_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../app/config/bootstrap.php';
require __DIR__ . '/../vendor/autoload.php';

// $config = require __DIR__ . '/../app/config/config.php';

// session_start();

// Flight::register(
//     'db', 
//     PDO::class, 
//     [$config['db_dsn']], 
//     function (PDO $pdo) {
//         $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//         $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
// });

// // Dossier des vues
// Flight::set('flight.views.path', $config['views_path']);

// // Chargement des routes
// require __DIR__ . '/../app/config/routes.php';

// /* NOVAIKO : (debut)
// C'est pour afficher les erreurs?*/
// // Flight::set('flight', true);
// /* NOVAIKO : (fin)*/

// // Démarrage de Flight
// Flight::start();
