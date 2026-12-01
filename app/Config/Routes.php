<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'ProdutoController::index');
$routes->get('/principal', 'ProdutoController::index');
$routes->get('/catalogo', 'ProdutoController::index');
$routes->get('/produto/(:num)', 'ProdutoController::detalhes/$1');
$routes->get('/Equipe', 'Home::equipe');
$routes->get('/equipe', 'Home::equipe');
$routes->get('/Vendas', 'ProdutoController::detalhes/1');
$routes->get('/Vitrine', 'CarroController::index');