<?php

require_once __DIR__ . '/src/Respuesta.php';
require_once __DIR__ . '/src/Model/Paquete.php';
require_once __DIR__ . '/src/Data/PaqueteDataHandler.php';
require_once __DIR__ . '/src/Controller/PaqueteController.php';
require_once __DIR__ . '/src/Router/Router.php';

$router = new Router();
$controller = new PaqueteController();

$router->add('GET', '/paquetes', [$controller, 'obtenerTodos']);
$router->add('GET', '/paquetes/{id}', [$controller, 'obtenerPorId']);
$router->add('POST', '/paquetes', [$controller, 'crear']);
$router->add('PUT', '/paquetes/{id}', [$controller, 'actualizar']);
$router->add('DELETE', '/paquetes/{id}', [$controller, 'borrar']);

$router->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);