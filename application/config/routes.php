<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'katalog_controller';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['kategori/(:any)'] = 'katalog_controller/kategori/$1';
$route['produk/(:any)']   = 'katalog_controller/detail/$1';
$route['register']        = 'auth_controller/register';
$route['login']           = 'auth_controller/login';
$route['logout']          = 'auth_controller/logout';