<?php

namespace Model;

use Helpers\Custom;

class ActiveRecord
{
    protected static $db;

    /**  nombre de la tabla en la base de datos
     * @var string $tabla
     */
    protected static $tabla = '';

    /**  llave primaria de la tabla
     * @var string $primaryKey 
     */
    protected static $primaryKey = '';

    /** define si la llave es auto incremental valor por defecto true
     * @var bool $autoIncremental 
     */
    protected static $autoIncremental = true;

    /**  columnas de la tabla
     * @var array $columnasDB
     */
    protected static $columnasDB = [];

    /**  cadena de consulta armable
     * @var string $query 
     */
    private $query;

    /**  parametros de la consulta
     * @var array $params
     */
    private $params = [];

    public static function setDB($database)
    {
        self::$db = $database;
    }

    public static function select($fields = "*")
    {
        $instance = new static();
        $instance->query = "SELECT " . $fields . " FROM " . static::$tabla . " ";
        return $instance;
    }

    public function where($field, $condition, $value)
    {
        if (str_starts_with('IN', $condition)) {
            $this->query .= " WHERE " . $field . " " . $condition . "( $value )";
            return $this;
        }

        $this->query .= " WHERE " . $field . " " . $condition . " :$field ";
        $this->params[$field] = $value;
        return $this;
    }

    public function and($field, $condition, $value)
    {

        $this->query .= " AND " . $field . " " . $condition; //. " :$field ";

        if (property_exists((object) $this->params, $field)) {
            $field = $field . random_password(3, "numeric");
        }

        $this->query .= " :$field ";
        $this->params[$field] = $value;
        return $this;
    }

    public function or($field, $condition, $value)
    {
        $this->query .= " OR " . $field . " " . $condition; //. " :$field ";
        if (property_exists((object) $this->params, $field)) {
            $field = $field . random_password(3, "numeric");
        }
        $this->query .= " :$field ";
        $this->params[$field] = $value;
        return $this;
    }

    public function groupBy($param)
    {
        $this->query .= " GROUP BY " . $param;
        return $this;
    }

    public function orderBy($param)
    {
        $this->query .= " ORDER BY " . $param;
        return $this;
    }

    public function limit($limit)
    {
        $this->query .= " LIMIT " . $limit;
        return $this;
    }

    public function offSet($row)
    {
        $this->query .= " OFFSET " . $row;
        return $this;
    }

    public function get()
    {
        try {
            $link = self::$db;

            if (!$link->inTransaction()) {
                $link->beginTransaction();
            }

            if (str_starts_with($this->query, 'SELECT') == false) {
                throw new \Exception('Error de Consulta');
            }

            $stmt = $link->prepare($this->query);

            if (!$stmt->execute($this->params)) {
                $link->rollBack();
                $error = $stmt->errorInfo();
                throw new \Exception($error[2]);
            }


            $rows = $this->selectedRows() == "*" ? [] : explode(',', $this->selectedRows());
            $array = [];
            $registro = $stmt->fetchAll();

            for ($i = 0; $i < sizeof($registro); $i++) {
                $array[] = static::createObject($registro[$i], $rows);
            }

            $stmt->closeCursor();
            $link->commit();

            return  $array;
        } catch (\Exception $e) {
            $link->rollBack();
            throw $e;
        } finally {
            $link = null;
        }
    }

    public function add()
    {
        $atributes = self::attributes(static::$autoIncremental);
        $placeholders = "";
        $params = [];
        foreach ($atributes as $key => $value) {
            $placeholders .= ":{$key} ,";
        }

        $placeholders = substr($placeholders, 0, -1);

        $object = $this;

        foreach ($object as $key => $value) {
            if (static::$autoIncremental && str_starts_with($key, 'Id')) continue;
            if ($key == "query") continue;
            if ($key == "params") continue;
            $params[$key] = $value;
        }

        $query = "INSERT INTO " . static::$tabla . " (";
        $query .= join(',', array_keys($atributes));
        $query .= ") VALUES (";
        $query .= $placeholders;
        $query .= ") ";

        if ($id = self::execQuery($query, $params)) {
            return $id;
        } else {
            return false;
        }
    }

    public static function update($rows)
    {
        $placeholders = "";
        $instance = new static();
        $instance->query = "UPDATE " . static::$tabla . " SET ";

        foreach ($rows as $key => $value) {
            $placeholders .= "$key = :{$key} ,";
            $instance->params[$key] = $value;
        }

        $instance->query = "UPDATE " . static::$tabla . " SET " . substr($placeholders, 0, -1);

        return $instance;
    }

    public static function delete()
    {
        $instance = new static();

        $instance->query = "DELETE FROM " . static::$tabla; //. " WHERE " . $placeholders;

        return $instance;
    }

    public function exec()
    {
        $link = self::$db;

        try {

            if (!$link->inTransaction()) {
                $link->beginTransaction();
            }

            $stmt = $link->prepare($this->query);

            if (!$stmt->execute($this->params)) {
                $link->rollBack();
                $error = $stmt->errorInfo();
                throw new \Exception($error[2]);
            }

            if (strpos($this->query, 'UPDATE') !== false) {
                $stmt->closeCursor();
                return $link->commit();
            } elseif (strpos($this->query, 'DELETE') !== false) {

                if ($stmt->rowCount() > 0) {
                    $stmt->closeCursor();
                    $link->commit();
                    return true;
                }

                $link->rollBack();
                return false; // Nada ha sido borrado
            }
        } catch (\Exception $e) {
            $link->rollBack();
            throw $e;
        } finally {
            $link = null;
        }
    }

    public static function execQuery($query, $params = [])
    {
        $link = self::$db;

        try {
            if (!$link->inTransaction()) {
                $link->beginTransaction();
            }

            $stmt = $link->prepare($query);

            if (!$stmt->execute($params)) {
                $link->rollBack();
                $error = $stmt->errorInfo();
                throw new \Exception($error[2]);
            }

            if (stripos($query, 'INSERT') !== false) {
                $id = $link->lastInsertId();
                $stmt->closeCursor();
                $link->commit();
                return $id;
            } elseif (stripos($query, 'SELECT') !== false) {
                $result = $stmt->fetchAll();
                for ($i = 0; $i < sizeof($result); $i++) {
                    $array[] = self::createCustomObject($result[$i]);
                }
                $stmt->closeCursor();
                $link->commit(); // Commit even for SELECT
                return $result;
            }
        } catch (\Exception $e) {
            if ($link->inTransaction()) {
                $link->rollBack();
            }
            throw $e;
        } finally {
            $link = null;
        }
    }

    protected static function attributes()
    {
        $atributes = [];
        foreach (static::$columnasDB as $column) {
            if (static::$autoIncremental && str_starts_with($column, 'Id')) continue;
            $atributes[$column] = $column;
        }
        return $atributes;
    }

    function isProperty($args)
    {
        foreach ($args as $key => $value):
            if (!property_exists($this, $key)) {
                throw new \Exception('Declare una propiedad existente');
            }
        endforeach;
    }

    protected function selectedRows()
    {
        $select = preg_quote('SELECT', '/');
        $from = preg_quote('FROM', '/');

        $pattern = "/$select(.*?)$from/";

        $rows = preg_match($pattern, $this->query, $matchs) ? trim($matchs[1]) : '';

        if (strlen($rows) == 0) {
            throw new \Exception('Error interno codigo 1124');
        }

        $selected = explode(',', $rows);

        for ($i = 0; $i < sizeof($selected); $i++):
            $selected[$i] = trim($selected[$i]);
        endfor;

        return implode(",", $selected);
    }

    protected static function createObject($registro, $rows)
    {
        $objeto = new static;

        unset($objeto->query);
        unset($objeto->params);
        foreach ($registro as $key => $value) {
            if (property_exists($objeto, $key)) {
                $objeto->$key = $value;
            }
        }

        if (sizeof($rows) > 0) {
            foreach (get_object_vars($objeto) as $property => $value):
                if (!in_array($property, $rows)) {
                    unset($objeto->$property);
                }
            endforeach;
        }


        return $objeto;
    }

    protected static function createCustomObject($registro)
    {
        $customObject = new Custom();
        foreach ($registro as $key => $value) {
            $customObject->$key = $value;
        }

        return $customObject;
    }
}
