<?php

namespace Controllers;

class ExampleController
{
    //se puede seguir un patron de funciones como laravel

    //carga de vista
    static function index()
    {

        render('example/index', [
            'title' => 'Pagina de ejemplo usando el controlador y definido en el archivo index',
            'h1' => 'Contenido del h1 insertado'
        ]);
    }


    // $parameter(puedes ponerle otro nombre) es una variable que usaras para obtener la variable param de la ruta
    // ejemplo de muestra de datos usando response 
    static function show($parameter)
    {
        $ejemplo = $parameter['IdEjemplo'];
        response('Un texto en español ' . $ejemplo, 200, ["Content-Language: es"]);
    }

    // $parameter(puedes ponerle otro nombre) es una variable que usaras para obtener la variable param de la ruta
    // ejemplo de cargar imagen
    static function showImage()
    {
        response("<img src='/assets/imagen.jpg' alt='Imagen'>", 200);
    }

    
}
