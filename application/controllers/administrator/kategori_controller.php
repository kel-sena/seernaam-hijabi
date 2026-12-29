<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class kategori_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('admin_login');
        is_admin_logged_in();
        $this->load->model('produk_kategori_model');
    }

    public function index()
    {
        $this->_tampil('kategori/index', array('list' => $this->produk_kategori_model->get_all()));
    }

    public function tambah()
    {
        if ($this->_valid()) {
            $this->produk_kategori_model->tambah($this->_data());
            $this->_selesai('success', 'Kategori ditambahkan.');
        }
        $this->_tampil('kategori/tambah_kategori', array());
    }

    public function ubah($id = '')
    {
        $row = $this->_cari($id);
        if ($this->_valid()) {
            $this->produk_kategori_model->ubah($id, $this->_data());
            $this->_selesai('success', 'Kategori diubah.');
        }
        $this->_tampil('kategori/ubah_kategori', array('row' => $row));
    }

    public function hapus($id = '')
    {
        if ($this->input->method() !== 'post') show_404();
        $this->_cari($id);
        if ($this->produk_kategori_model->dipakai($id)) {
            $this->_selesai('danger', 'Kategori masih dipakai produk.');
        }
        $this->produk_kategori_model->hapus($id);
        $this->_selesai('success', 'Kategori dihapus.');
    }

    private function _valid()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|required|max_length[255]');
        return $this->form_validation->run();
    }

    private function _data()
    {
        return array('nama' => $this->input->post('nama'), 'deskripsi' => $this->input->post('deskripsi'));
    }

    private function _cari($id)
    {
        if (!ctype_digit($id)) show_404();
        $row = $this->produk_kategori_model->get_by_id($id);
        if (!$row) show_404();
        return $row;
    }

    private function _selesai($tipe, $teks)
    {
        $this->session->set_flashdata('pesan', '<div class="alert alert-'.$tipe.'">'.$teks.'</div>');
        redirect('administrator/kategori');
    }

    private function _tampil($view, $data)
    {
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/'.$view, $data);
        $this->load->view('administrator/templates/footer');
    }
}