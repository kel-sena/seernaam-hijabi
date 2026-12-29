<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'katalog_controller';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// pelanggan
$route['kategori/(:any)']         = 'katalog_controller/kategori/$1';
$route['produk/(:any)']           = 'katalog_controller/detail/$1';
$route['register']                = 'auth_controller/register';
$route['login']                   = 'auth_controller/login';
$route['logout']                  = 'auth_controller/logout';
$route['keranjang']               = 'keranjang_controller/index';
$route['keranjang/tambah/(:any)'] = 'keranjang_controller/tambah/$1';
$route['keranjang/ubah/(:any)']   = 'keranjang_controller/ubah/$1';
$route['keranjang/hapus/(:any)']  = 'keranjang_controller/hapus/$1';
$route['checkout']                = 'pesanan_controller/checkout';
$route['pesanan']                 = 'pesanan_controller/index';
$route['pesanan/(:any)']          = 'pesanan_controller/detail/$1';
$route['bayar/(:any)']            = 'pesanan_controller/bayar/$1';

$route['keranjang']               = 'keranjang_controller/index';
$route['keranjang/tambah/(:any)'] = 'keranjang_controller/tambah/$1';
$route['keranjang/ubah/(:any)']   = 'keranjang_controller/ubah/$1';
$route['keranjang/hapus/(:any)']  = 'keranjang_controller/hapus/$1';
$route['checkout']                = 'pesanan_controller/checkout';
$route['pesanan']                 = 'pesanan_controller/index';
$route['pesanan/(:any)']          = 'pesanan_controller/detail/$1';
$route['bayar/(:any)']            = 'pesanan_controller/bayar/$1';

// admin
$route['admin']        = 'administrator/Admin_dashboard_controller/index';
$route['admin/login']  = 'administrator/Admin_auth_controller/index';
$route['admin/logout'] = 'administrator/Admin_auth_controller/logout';
$route['administrator/kategori']              = 'administrator/kategori_controller/index';
$route['administrator/kategori/tambah']       = 'administrator/kategori_controller/tambah_kategori';
$route['administrator/kategori/ubah/(:num)']  = 'administrator/kategori_controller/ubah_kategori/$1';
$route['administrator/kategori/hapus/(:num)'] = 'administrator/kategori_controller/hapus_kategori/$1';
$route['administrator/produk']                = 'administrator/Produk_controller/index';
$route['administrator/produk/tambah']         = 'administrator/Produk_controller/tambah_produk';
$route['administrator/produk/ubah/(:num)']    = 'administrator/Produk_controller/ubah_produk/$1';
$route['administrator/produk/hapus/(:num)']   = 'administrator/Produk_controller/hapus_produk/$1';
$route['administrator/ongkir']                = 'administrator/Ongkir2422500074_controller/index';
$route['administrator/ongkir/tambah']         = 'administrator/Ongkir2422500074_controller/tambah_ongkir';
$route['administrator/ongkir/ubah/(:num)']    = 'administrator/Ongkir2422500074_controller/ubah_ongkir/$1';
$route['administrator/ongkir/hapus/(:num)']   = 'administrator/Ongkir2422500074_controller/hapus_ongkir/$1';
$route['admin/pesanan']                       = 'administrator/Admin_pesanan_controller/index';
$route['admin/pesanan/cetak/(:num)']          = 'administrator/Admin_pesanan_controller/cetak_struk/$1';
$route['admin/pesanan/input-kirim/(:num)']    = 'administrator/Admin_pesanan_controller/input_pengiriman/$1';
$route['admin/pesanan/data-kirim/(:num)']     = 'administrator/Admin_pesanan_controller/data_kirim/$1';
$route['admin/pesanan/cetak-kirim/(:num)']    = 'administrator/Admin_pesanan_controller/cetak_kirim/$1';
$route['admin/laporan']                       = 'administrator/Admin_laporan_controller/index';

$route['admin/login']          = 'administrator/admin_auth_controller/login';
$route['admin/logout']         = 'administrator/admin_auth_controller/logout';
$route['admin']                = 'administrator/admin_controller/index';
$route['admin/pesanan']        = 'administrator/admin_controller/pesanan';
$route['admin/kirim/(:any)']   = 'administrator/admin_controller/kirim/$1';
$route['admin/struk/(:any)']   = 'administrator/admin_controller/struk/$1';
$route['admin/surat/(:any)']   = 'administrator/admin_controller/surat/$1';
$route['admin/laporan']        = 'administrator/admin_controller/laporan';