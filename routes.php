<?php

require_once 'core/Router.php';

$router = new Router();

$router->get('/', 'front/FrontHomeController@index');
$router->get('/products', 'front/FrontProductController@index');
$router->get('/cart', 'front/FrontCartController@index');
/*
|--------------------------------------------------------------------------
| Admin Products
|--------------------------------------------------------------------------
*/
$router->get('/admin/products', 'admin/ProductController@index');
$router->get('/admin/products/create', 'admin/ProductController@create');
$router->post('/admin/products/store', 'admin/ProductController@store');
$router->get('/admin/products/edit', 'admin/ProductController@edit');
$router->post('/admin/products/update', 'admin/ProductController@update');
$router->get('/admin/products/delete', 'admin/ProductController@delete');
$router->get('/admin/products/delete-image', 'admin/ProductController@deleteImage');

/*
|--------------------------------------------------------------------------
| Admin Categories
|--------------------------------------------------------------------------
*/
$router->get('/admin/categories', 'admin/CategoryController@index');
$router->get('/admin/categories/create', 'admin/CategoryController@create');
$router->post('/admin/categories/store', 'admin/CategoryController@store');
$router->get('/admin/categories/edit', 'admin/CategoryController@edit');
$router->post('/admin/categories/update', 'admin/CategoryController@update');
$router->get('/admin/categories/delete', 'admin/CategoryController@delete');
/*
|--------------------------------------------------------------------------
| Admin Employees
|--------------------------------------------------------------------------
*/
$router->get('/admin/employees', 'admin/EmployeeController@index');
$router->get('/admin/employees/create', 'admin/EmployeeController@create');
$router->post('/admin/employees/store', 'admin/EmployeeController@store');
$router->get('/admin/employees/edit', 'admin/EmployeeController@edit');
$router->post('/admin/employees/update', 'admin/EmployeeController@update');
$router->get('/admin/employees/delete', 'admin/EmployeeController@delete');
$router->get('/admin/employees/delete-image', 'admin/EmployeeController@deleteImage');
/*
|--------------------------------------------------------------------------
| Admin Projects
|--------------------------------------------------------------------------
*/
$router->get('/admin/projects', 'admin/PreviousProjectController@index');
$router->get('/admin/projects/create', 'admin/PreviousProjectController@create');
$router->post('/admin/projects/store', 'admin/PreviousProjectController@store');
$router->get('/admin/projects/edit', 'admin/PreviousProjectController@edit');
$router->post('/admin/projects/update', 'admin/PreviousProjectController@update');
$router->get('/admin/projects/delete', 'admin/PreviousProjectController@delete');
$router->get('/admin/projects/delete-image', 'admin/PreviousProjectController@deleteImage');
/*
|--------------------------------------------------------------------------
| Admin company info
|--------------------------------------------------------------------------
*/
$router->get('/admin/company-info', 'admin/CompanyController@index');
$router->post('/admin/company-info/update', 'admin/CompanyController@update');
$router->post('/admin/company-info/create', 'admin/CompanyController@create');
$router->get('/admin/company-info/edit', 'admin/CompanyController@edit');
$router->post('/admin/company-info/store', 'admin/CompanyController@store');
/*
|--------------------------------------------------------------------------
| Admin Auth Login
|--------------------------------------------------------------------------
*/
$router->get('/admin/login', 'admin/AdminAuthController@login');
$router->post('/admin/login/process', 'admin/AdminAuthController@process');
$router->get('/admin/logout', 'admin/AdminAuthController@logout');
$router->get('/admin/dashboard', 'admin/DashboardController@index');

$router->resolve();
