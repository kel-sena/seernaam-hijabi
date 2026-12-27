<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_controller extends CI_Controller
{
    private $_keranjang;

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('id_pelanggan')) redirect('login');
        $this->load->model(array('Keranjang_model', 'Produk_model', 'Kategori_model'));
        $this->_keranjang = $this->Keranjang_model->get_keranjang($this->session->userdata('id_pelanggan'));
    }

    public function index()
    {
        $data = array(
            'judul'           => 'Keranjang',
            'daftar_kategori' => $this->Kategori_model->get_all(),
            'items'           => $this->Keranjang_model->get_item($this->_keranjang['id_keranjang'])
        );
        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/keranjang', $data);
        $this->load->view('ecom/template/footer');
    }

    public function tambah($id = '')
    {
        $this->_proses($id, true);
    }

    public function ubah($id = '')
    {
        $this->_proses($id, false);
    }

    public function hapus($id = '')
    {
        if (!ctype_digit($id)) show_404();
        if ($this->input->method() === 'post') {
            $this->Keranjang_model->hapus($this->_keranjang['id_keranjang'], $id);
        }
        redirect('keranjang');
    }

    private function _proses($id, $ditambah)
    {
        if (!ctype_digit($id)) show_404();
        $produk = $this->Produk_model->get_by_id($id);
        if (!$produk) show_404();

        $jumlah = $this->input->post('jumlah');
        if (ctype_digit($jumlah) && $jumlah > 0) {
            $kid = $this->_keranjang['id_keranjang'];
            $lama = $this->Keranjang_model->get_baris($kid, $id);
            if ($ditambah && $lama) $jumlah += $lama['jumlah'];

            if ($jumlah <= $produk['stok']) {
                $this->Keranjang_model->simpan($kid, $id, $jumlah);
                $this->_pesan('success', 'Keranjang diperbarui.');
            } else {
                $this->_pesan('danger', 'Stok tidak cukup.');
            }
        } else {
            $this->_pesan('danger', 'Jumlah tidak valid.');
        }
        redirect('keranjang');
    }

    private function _pesan($tipe, $teks)
    {
        $this->session->set_flashdata('pesan', '<div class="alert alert-'.$tipe.'">'.$teks.'</div>');
    }
}