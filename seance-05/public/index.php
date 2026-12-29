<?php
session_start();
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';

use App\Core\Request;
use App\Core\Router;

$routes = require __DIR__ . '/../config/routes.php';

Router::repartir(Request::methode(), Request::chemin(), $routes);
