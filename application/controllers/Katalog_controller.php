<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->model('Kategori_model');
    }

    public function index()
    {
        $cari = $this->input->get('q');
        $cari = is_string($cari) ? trim($cari) : '';
        $this->_tampil('ecom/katalog', array(
            'judul'  => 'Semua Produk',
            'produk' => $this->Produk_model->get_all(null, $cari),
            'cari'   => $cari
        ));
    }

    public function kategori($id = '')
    {
        if (!ctype_digit($id)) show_404();
        $kategori = $this->Kategori_model->get_by_id($id);
        if (!$kategori) show_404();

        $this->_tampil('ecom/katalog', array(
            'judul'  => $kategori['nama'],
            'produk' => $this->Produk_model->get_all($id),
            'cari'   => ''
        ));
    }

    public function detail($id = '')
    {
        if (!ctype_digit($id)) show_404();
        $produk = $this->Produk_model->get_by_id($id);
        if (!$produk) show_404();

        $this->_tampil('ecom/detail', array('judul' => $produk['nama'], 'p' => $produk));
    }

    private function _tampil($view, $data)
    {
        $data['daftar_kategori'] = $this->Kategori_model->get_all();
        $this->load->view('ecom/template/header', $data);
        $this->load->view($view, $data);
        $this->load->view('ecom/template/footer');
    }
}