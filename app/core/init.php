<?php

require_once __DIR__.'/../../config/config.php';
require_once 'database.php';
require_once 'funciones.php';
require_once __DIR__ .'/../../vendor/autoload.php';

secureSession();

use Model\ActiveRecord;

$db = new DB();

ActiveRecord::setDB($db);