<?php
require __DIR__ .'/../src/Router.php';
require __DIR__ . '/../Controllers/HomeController.php';

$route = new Router();

$route->get('/',[new HomeController(), 'index']);
$route->get('/create',[new HomeController(), 'craete']);
$route->get('/update',[new HomeController(), 'update']);
$route->get('/delete',[new HomeController(), 'delete']);

$requested_uri = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
$baseDir = strtolower(dirname($_SERVER['SCRIPT_NAME']));
$requested_uri = str_replace($baseDir ,'', $requested_uri);
$method = $_SERVER['REQUEST_METHOD'];
$route-> dispatch($method, $requested_uri);