<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

// use App\Controller\HomeController;
// use App\Controller\PostController;
// use App\Utils\DatabaseFactory;
use App\Controller\TourneeFormController;
use App\Middleware\SecurityHeadersMiddleware;
use flight\net\Router;

$router->group('', function (Router $router) {

    // Page d'accueil
    $router->get('/', [TourneeFormController::class, 'index']);

    // Affichage du formulaire
    $router->get('/formulaire', [TourneeFormController::class, 'index']);

    // Traitement du formulaire (plus tard)
    // $router->post('/tournee/save', [FormulaireController::class, 'save']);
}, [SecurityHeadersMiddleware::class]);