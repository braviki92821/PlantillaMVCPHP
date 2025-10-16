<?php

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();


//configuraciones principales del mvc
define('PROD', $_ENV['APP_PROD']);
define('DEBUG', false);
define('PORT', $_ENV['APP_PORT']);
define('SITE_NAME', $_ENV['APP_NAME']);
define('DOMAIN', $_ENV['APP_DOMAIN']);
define('PROTOCOL', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
define('HOST', PROD ? $_SERVER['HTTP_HOST'] :  $_ENV['APP_HOST'] . ':' . PORT);
// define('HOST', $_SERVER['HTTP_HOST'] === 'localhost' ? (PROD == false? 'localhost:' . PORT : 'localhost') : $_SERVER['HTTP_HOST']);
define('URL', PROTOCOL . '://' . HOST . '/'); // URL del sitio
define('DS', DIRECTORY_SEPARATOR);
define('DB_ENGINE', $_ENV['DB_ENGINE']);
define('DB_PORT', $_ENV['DB_PORT']);
define('DB_HOST', $_ENV['DB_HOST']);
define('DB_NAME', $_ENV['DB_DATABASE']);
define('DB_USER', $_ENV['DB_USERNAME']);
define('DB_PASS', $_ENV['DB_PASSWORD']);
define('DB_CHARSET', $_ENV['DB_CHARSET']);
define('AUTH_SALT', $_ENV['AUTH_SALT']);

//variables para uso interno entre metodos ejemplo uploads para la subida de archivos de tu control de usuarios y assets para personalizar paginas
define('VIEWS', __DIR__ . '/../app/views' . DS);
define('STORAGE', __DIR__ . '/../public/uploads' . DS);
define('ASSETS', __DIR__ . '/../public/assets' . DS);

// require_once __DIR__.'/../public/uploads'

//variables del sistema de archivos para importaciones en el HTML
//puedes agregar tus variables segun tus necesidades
define('HEADERS', __DIR__ . '/../app/templates' . DS . 'headers');
define('FOOTERS', __DIR__ . '/../app/templates' . DS . 'footers');
define('SIDEBARS', __DIR__ . '/../app/templates' . DS . 'sidebars');
define('TOPBARS', __DIR__ . '/../app/templates' . DS . 'topbars');


//variables que puedes usar segun la configuracion de tus rutas en el servidor
//puedes agregar tus variables segun tus necesidades
define('CSS', '/css/');
define('JS', '/js/');
