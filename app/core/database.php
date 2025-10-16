<?php

class DB
{

    private $link;
    private $engine;
    private $host;
    private $name;
    private $user;
    private $pass;
    private $charset;
    private $options;

    /**
     * Constructor para nuestra clase
     */
    public function __construct()
    {
        $this->engine  = DB_ENGINE;
        $this->name    = DB_NAME;
        $this->user    = DB_USER;
        $this->pass    = DB_PASS;
        $this->charset = DB_CHARSET;
        $this->host    = DB_HOST;
        $this->options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        return $this;
    }


    /**
     * Método para abrir una conexión a la base de datos
     *
     * @return mixed
     */
    function connect()
    {
        try {
            $this->link = new PDO($this->engine . ':host=' . $this->host . ';dbname=' . $this->name . ';charset=' . $this->charset, $this->user, $this->pass, $this->options);
            return $this->link;
        } catch (PDOException $e) {
            die(sprintf('No  hay conexión a la base de datos, hubo un error: %s', $e->getMessage()));
        }
    }
}
