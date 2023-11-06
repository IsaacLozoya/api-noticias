<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
// $routes->resource('noticias',['controller' => 'ControladorNoticias']);

//CRUD

$routes->get('noticias', 'NoticiasController::index'); 
$routes->get('noticias/new','NoticiasController::new'); 
$routes->post('noticias','NoticiasController::create');
$routes->get('noticias/(:num)', 'NoticiasController::show/$1');
$routes->get('noticias/edit/(:num)','NoticiasController::edit/$1');
$routes->put('noticias/(:num)','NoticiasController::update/$1');
$routes->delete('noticias/(:num)', 'NoticiasController::delete/$1');