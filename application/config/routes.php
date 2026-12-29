<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'katalog_controller';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Ersa
$route['kategori/(:any)'] = 'katalog_controller/kategori/$1';
$route['produk/(:any)']   = 'katalog_controller/detail/$1';
$route['register']        = 'auth_controller/register';
$route['login']           = 'auth_controller/login';
$route['logout']          = 'auth_controller/logout';

// Amel
$route['keranjang']               = 'keranjang_controller/index';
$route['keranjang/tambah/(:any)'] = 'keranjang_controller/tambah/$1';
$route['keranjang/ubah/(:any)']   = 'keranjang_controller/ubah/$1';
$route['keranjang/hapus/(:any)']  = 'keranjang_controller/hapus/$1';
$route['checkout']                = 'pesanan_controller/checkout';
$route['pesanan']                 = 'pesanan_controller/index';
$route['pesanan/(:any)']          = 'pesanan_controller/detail/$1';
$route['bayar/(:any)']            = 'pesanan_controller/bayar/$1';

// Nasywa
$route['administrator']              = 'administrator/Admin_dashboard_controller/index';
$route['administrator/login']        = 'administrator/Admin_auth_controller/login';
$route['administrator/logout']       = 'administrator/Admin_auth_controller/logout';
$route['administrator/pesanan']      = 'administrator/Admin_pesanan_controller/index';
$route['administrator/data-kirim']   = 'administrator/Admin_pesanan_controller/data_kirim';
$route['administrator/kirim/(:any)'] = 'administrator/Admin_pesanan_controller/input_pengiriman/$1';
$route['administrator/struk/(:any)'] = 'administrator/Admin_pesanan_controller/cetak_struk/$1';
$route['administrator/surat/(:any)'] = 'administrator/Admin_pesanan_controller/cetak_kirim/$1';
$route['administrator/laporan']      = 'administrator/Admin_laporan_controller/index';
$route['administrator/pelanggan']    = 'administrator/Admin_pelanggan_controller/index';

$route['administrator/kategori']              = 'administrator/Kategori_controller/index';
$route['administrator/kategori/tambah']       = 'administrator/Kategori_controller/tambah';
$route['administrator/kategori/ubah/(:any)']  = 'administrator/Kategori_controller/ubah/$1';
$route['administrator/kategori/hapus/(:any)'] = 'administrator/Kategori_controller/hapus/$1';
$route['administrator/produk']                = 'administrator/Produk_controller/index';
$route['administrator/produk/tambah']         = 'administrator/Produk_controller/tambah';
$route['administrator/produk/ubah/(:any)']    = 'administrator/Produk_controller/ubah/$1';
$route['administrator/produk/hapus/(:any)']   = 'administrator/Produk_controller/hapus/$1';

// Ongkir
$route['administrator/ongkir']              = 'administrator/Ongkir2422500074_controller/index';
$route['administrator/ongkir/tambah']       = 'administrator/Ongkir2422500074_controller/tambah_ongkir';
$route['administrator/ongkir/ubah/(:num)']  = 'administrator/Ongkir2422500074_controller/ubah_ongkir/$1';
$route['administrator/ongkir/hapus/(:num)'] = 'administrator/Ongkir2422500074_controller/hapus_ongkir/$1';
