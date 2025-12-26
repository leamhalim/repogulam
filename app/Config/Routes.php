<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/web1', 'Web1::index');
$routes->get('/web2', 'Web2::index');


