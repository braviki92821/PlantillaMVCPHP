<?php

require_once __DIR__ . '/../app/core/init.php';

use Controllers\ExampleController;
use Routes\Router;

$router = new Router();


//ejemplo de rutas sencillo sin controlador
$router->get('/welcome', function () {
    render('bienvenida', [
        'title' => 'welcome',
        'archivos' => [
            'hola' => 'pa ti mi cola jajaja',
            'HADsd' => 5,
        ]
    ]);
});


$router->get('/404', function () {
    render('404');
});

//rutas de ejemplo con controlador 
$router->get('/ejemplos', [ExampleController::class, 'index']);
$router->get('/ejemplos/image', [ExampleController::class, 'showImage']);
$router->get('/ejemplos/{IdEjemplo}', [ExampleController::class, 'show']);


$router->checkRoutes();
