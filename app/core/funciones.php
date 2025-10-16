<?php

use Helpers\Controller;
//las funciones en este archivo son globales

/** Configuracion para la session en PHP
 * @return void
 */
function secureSession()
{
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => PROD,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

/** Muestra en pantalla la informacion de la variable y deteniendo la ejecucion
 * @param $variable variable a mostrar para debug
 * @return string devuelve la informacion de la variable
 */
function debuguear($variable): string
{
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}


/**
 * Muestra en pantalla los valores pasados sin detener la ejecucion
 *
 * @param mixed $data informacion a mostrar
 * @return void
 */
function debug($data)
{
    echo '<pre>';
    if (is_array($data) || is_object($data)) {
        print_r($data);
    } else {
        echo $data;
    }
    echo '</pre>';
}

/** Metodo para renderizar vistas
 * @param string $view ruta del archivo ejemplo user/index omitir .php
 * @param array $datos informacion a pasar a la vista
 * @return void
 */
function render(string $view, $data = [])
{
    foreach ($data as $key => $value) {
        $$key = $value;
    }

    if (!is_file(VIEWS . $view . '.php')) {
        die(sprintf('Vista no encontrada".', $view));
    }

    include_once VIEWS . $view . '.php';
}


function getObject(Object $objeto)
{
    return $objeto;
}


if (! function_exists('response')) {
    function response($content = '', $status = 200,  $headers = [])
    {
        $controller = new Controller();

        return $controller->response($content, $status, $headers);
    }
}


/**
 * Regresa la fecha de estos momentos
 *
 * @return string
 */
function now()
{
    return date('Y-m-d H:i:s');
}

/**
 * Genera un string o password
 *
 * @param integer $tamano
 * @param string $type
 * @return void
 */
function random_password($length = 8, $type = 'default')
{
    $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890-@$%/!?¡¿';

    if ($type === 'numeric') {
        $alphabet = '1234567890';
    }

    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache

    for ($i = 0; $i < $length; $i++) {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }

    return str_shuffle(implode($pass)); //turn the array into a string
}
