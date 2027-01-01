<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_controller extends CI_Controller
{
    private $_error = '';

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('admin_login');
        is_admin_logged_in();
        $this->load->model(array('Produk_model', 'produk_kategori_model', 'Produk_gambar_model'));
    }

    public function index()
    {
        $this->_tampil('produk/index', array('list' => $this->Produk_model->get_all()));
    }

    public function tambah()
    {
        $this->_proses('', 'produk/tambah_produk', array());
    }

    public function ubah($id = '')
    {
        $this->_proses($id, 'produk/ubah_produk', $this->_cari($id));
    }

    public function hapus($id = '')
    {
        if ($this->input->method() !== 'post') show_404();
        $this->_cari($id);
        if ($this->Produk_model->dipesan($id)) {
            $this->_selesai('danger', 'Produk sudah pernah dipesan. Ubah stoknya jadi 0 saja.');
        }
        $this->Produk_gambar_model->hapus($id);
        $this->Produk_model->hapus($id);
        $this->_selesai('success', 'Produk dihapus.');
    }

    private function _proses($id, $view, $row)
    {
        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|required');
        $this->form_validation->set_rules('categori_id', 'Kategori', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('harga', 'Harga', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('stok', 'Stok', 'required|is_natural');
        $this->form_validation->set_rules('warna', 'Warna', 'trim|max_length[255]');

        if ($this->form_validation->run()
            && $this->produk_kategori_model->get_by_id($this->input->post('categori_id'))) {
            $file = $this->_upload();
            if ($this->_error === '') {
                $data = array();
                foreach (array('nama', 'deskripsi', 'categori_id', 'harga', 'stok', 'warna') as $f) {
                    $data[$f] = $this->input->post($f);
                }
                if ($id === '') {
                    $id = $this->Produk_model->tambah($data);
                } else {
                    $this->Produk_model->ubah($id, $data);
                }
                if ($file) {
                    $this->Produk_gambar_model->hapus($id);
                    $this->Produk_gambar_model->simpan($id, $file);
                }
                $this->_selesai('success', 'Produk disimpan.');
            }
        }
        $this->_tampil($view, array('row' => $row, 'error' => $this->_error,
            'kategori' => $this->produk_kategori_model->get_all()));
    }

    private function _upload()
    {
        if (empty($_FILES['gambar']['name'])) return null;
        $this->load->library('upload', array('upload_path' => './uploads/',
            'allowed_types' => 'jpg|jpeg|png', 'max_size' => 2048, 'encrypt_name' => TRUE));
        if ($this->upload->do_upload('gambar')) return $this->upload->data('file_name');
        $this->_error = $this->upload->display_errors('', '');
        return null;
    }

    private function _cari($id)
    {
        if (!ctype_digit($id)) show_404();
        $row = $this->Produk_model->get_by_id($id);
        if (!$row) show_404();
        return $row;
    }

    private function _selesai($tipe, $teks)
    {
        $this->session->set_flashdata('pesan', '<div class="alert alert-'.$tipe.'">'.$teks.'</div>');
        redirect('administrator/produk');
    }

    private function _tampil($view, $data)
    {
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/'.$view, $data);
        $this->load->view('administrator/templates/footer');
    }
}