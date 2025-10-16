<?php

namespace Routes;

class Router
{
    public array $getRoutes = [];
    public array $postRoutes = [];
    private $location;

    /** Rutas que solo seran mostradas usando GET METHOD 
     * @param string $urlPattern ruta a usar /ejemplo/{ide} solo usar {} si requiere un param
     * @param array|callable $fn a ejecutar
     * @return array
     */
    public function get(string $urlPattern, callable $fn)
    {
        $this->getRoutes[$urlPattern] = $fn;
    }

    /** Rutas que solo seran ejecutadas cuando el usuario mande una solicitud tipo POST
     * @param string $urlPattern ruta a usar /ejemplo/{ide} solo usar {} si requiere un param
     * @param callable $fn a ejecutar
     * @return array
     */
    public function post(string $urlPattern, callable $fn)
    {
        $this->postRoutes[$urlPattern] =  $fn;
    }

    /** Verifica las rutas y ejecuta las funciones establecidas si no existe redirige a 404 vista
     * @return void
     */
    public function checkRoutes()
    {
        $currentUrl = $_SERVER['REQUEST_URI'] ?? '/';
        $currentUrl = explode('?', $currentUrl)[0];

        $routes = $_SERVER['REQUEST_METHOD'] === 'GET' ? $this->getRoutes : $this->postRoutes;

        foreach ($routes as $pattern => $fn) {
            $regex = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $pattern);
            $regex = "#^" . $regex . "$#";

            if (preg_match($regex, $currentUrl, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                call_user_func($fn, $params);
                return;
            }
        }

        $this->redirecTo('404');
    }


    public static function redirecTo($url)
    {
        $self = new self();
        $self->location = $url;

        // Si las cabeceras ya fueron envíadas
        if (headers_sent()) {
            echo '<script type="text/javascript">';
            echo 'window.location.href="' . URL . $self->location . '";';
            echo '</script>';
            echo '<noscript>';
            echo '<meta http-equiv="refresh" content="0;url=' . URL . $self->location . '" />';
            echo '</noscript>';
            die();
        }

        // Cuando pasamos una url externa a nuestro sitio
        if (strpos($self->location, 'http') !== false) {
            header('Location: ' . $self->location);
            die();
        }

        // Redirigir al usuario a otra sección
        header('Location: ' . URL . $self->location);
        die();
    }
}
