<?php
// routes.php
$router->get('/',            'HomeController@index');
$router->get('/busca',       'SearchController@index');
$router->get('/psicologo/{id}', 'PsychologistController@show');

$router->get('/login',       'AuthController@showLogin');
$router->post('/login',      'AuthController@login');

$router->get('/registro',    'AuthController@showRegister');
$router->post('/registro',   'AuthController@register');

$router->post('/logout',     'AuthController@logout');

$router->get('/agendar/{id}','BookingController@create');
$router->post('/agendar/{id}','BookingController@store');

$router->get('/painel',      'ClientDashboardController@index');
$router->get('/admin',       'AdminDashboardController@index');
$router->get('/profissionais', 'HomeController@professionals');