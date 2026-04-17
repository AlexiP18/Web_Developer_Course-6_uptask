<?php 

require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/env.php';
loadEnvFile(__DIR__ . '/../.env');
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../vendor/autoload.php';

// Conectarnos a la base de datos
use Model\ActiveRecord;
ActiveRecord::setDB($db);
