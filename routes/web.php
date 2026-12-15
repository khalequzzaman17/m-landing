<?php

$router->get('/install', 'InstallerController@index');
$router->post('/install', 'InstallerController@install');

$router->get('/', 'HomeController@index');
$router->get('/category/{slug}', 'HomeController@category');
$router->get('/go/{id}', 'LinkController@visit');

$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');

$router->group(['prefix' => 'admin', 'middleware' => ['auth']], function ($router) {
    $router->get('/', 'AdminController@index');
    $router->get('/password', 'AdminController@password');
    $router->post('/password', 'AdminController@updatePassword');
    $router->post('/profile', 'AdminController@updateProfile');

    $router->get('/links', 'LinkController@index');
    $router->get('/links/create', 'LinkController@create');
    $router->post('/links', 'LinkController@store');
    $router->get('/links/{id}/edit', 'LinkController@edit');
    $router->post('/links/{id}/update', 'LinkController@update');
    $router->post('/links/{id}/delete', 'LinkController@destroy');
    $router->post('/links/{id}/toggle-status', 'LinkController@toggleStatus');
    $router->post('/links/{id}/toggle-featured', 'LinkController@toggleFeatured');

    $router->get('/categories', 'CategoryController@index');
    $router->get('/categories/create', 'CategoryController@create');
    $router->post('/categories', 'CategoryController@store');
    $router->get('/categories/{id}/edit', 'CategoryController@edit');
    $router->post('/categories/{id}/update', 'CategoryController@update');
    $router->post('/categories/{id}/delete', 'CategoryController@destroy');

    $router->get('/settings', 'SettingsController@index');
    $router->post('/settings', 'SettingsController@update');
});
