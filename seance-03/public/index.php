<?php
session_start();
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/router.php';
require_once __DIR__ . '/../src/actions.php';

$routes = require __DIR__ . '/../src/routes.php';

$chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$chemin = $chemin === '/' ? '/' : rtrim($chemin, '/');

repartir($_SERVER['REQUEST_METHOD'], $chemin, $routes);
