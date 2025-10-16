<?php

namespace Helpers;

class Controller
{

    public function response($content = '', $status = 200,  $headers = [])
    {
        $instance = new self();

        if ($content == '') {
            return $instance;
        }

        http_response_code($status);
        foreach ($headers as $header):
            header($header);
        endforeach;

        echo $content;
    }

    /** Envia un json de respuesta
     * @param array $data informacion a enviar
     * @param int $status codigo de estatus
     */
    function json($data = [], $status = 200)
    {
        header('Content-Type: application/json');
        http_response_code($status);

        echo json_encode($data);
    }

    
}
