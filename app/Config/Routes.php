<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/saya','Home::saya');
$routes->get('/dashboard','Home::dashboard');
$routes->get('/curhat', 'SerenwitaController::curhat');
$routes->post('/curhat/tambah', 'SerenwitaController::tambahCurhat');
$routes->get('/motivasi', 'SerenwitaController::motivasi');
