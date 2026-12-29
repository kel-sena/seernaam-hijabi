<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_master_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('admin_login');
        is_admin_logged_in();
        $this->load->model('Master_model');
    }

    public function kategori()
    {
        $this->_tampil('kategori', array('list' => $this->Master_model->get_all('kategori')));
    }

    public function kategori_form($id = null)
    {
        $k = $id === null ? array() : $this->_cari('kategori', 'id_kategori', $id);
        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|required|max_length[255]');

        if ($this->form_validation->run()) {
            $this->Master_model->simpan('kategori', array(
                'nama' => $this->input->post('nama'),
                'deskripsi' => $this->input->post('deskripsi')), 'id_kategori', $id);
            $this->_selesai('success', 'Kategori disimpan.', 'admin/kategori');
        }
        $this->_tampil('kategori_form', array('k' => $k, 'id' => $id));
    }

    public function kategori_hapus($id = '')
    {
        $this->_cari('kategori', 'id_kategori', $id);
        if ($this->input->method() !== 'post') redirect('admin/kategori');
        if ($this->Master_model->dipakai('produk', array('categori_id' => $id))) {
            $this->_selesai('danger', 'Kategori masih dipakai produk.', 'admin/kategori');
        }
        $this->Master_model->hapus('kategori', array('id_kategori' => $id));
        $this->_selesai('success', 'Kategori dihapus.', 'admin/kategori');
    }

    public function produk()
    {
        $this->_tampil('produk', array('list' => $this->Master_model->get_all('produk')));
    }

    public function produk_form($id = null)
    {
        $p = $id === null ? array() : $this->_cari('produk', 'id_produk', $id);
        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|required');
        $this->form_validation->set_rules('categori_id', 'Kategori', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('harga', 'Harga', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('stok', 'Stok', 'required|is_natural');

        if ($this->form_validation->run()) {
            $this->_cari('kategori', 'id_kategori', $this->input->post('categori_id'));
            $gambar = null;
            if (!empty($_FILES['gambar']['name'])) {
                $this->load->library('upload', array(
                    'upload_path' => './uploads/', 'allowed_types' => 'jpg|jpeg|png',
                    'max_size' => 2048, 'encrypt_name' => TRUE));
                if (!$this->upload->do_upload('gambar')) {
                    $this->_selesai('danger', $this->upload->display_errors('', ''), 'admin/produk');
                }
                $gambar = $this->upload->data('file_name');
            }

            $data = array();
            foreach (array('nama', 'deskripsi', 'categori_id', 'harga', 'stok') as $f) {
                $data[$f] = $this->input->post($f);
            }
            $pid = $this->Master_model->simpan('produk', $data, 'id_produk', $id);

            if ($gambar) {
                $this->_hapus_gambar($pid);
                $this->Master_model->simpan('produk_gambar',
                    array('nama_gambar' => $gambar, 'produk_id' => $pid), 'id_gambar');
            }
            $this->_selesai('success', 'Produk disimpan.', 'admin/produk');
        }
        $this->_tampil('produk_form', array(
            'p' => $p, 'id' => $id, 'kategori' => $this->Master_model->get_all('kategori')));
    }

    public function produk_hapus($id = '')
    {
        $this->_cari('produk', 'id_produk', $id);
        if ($this->input->method() !== 'post') redirect('admin/produk');
        if ($this->Master_model->dipakai('pesanan_produk', array('produk_id' => $id))) {
            $this->_selesai('danger', 'Produk sudah ada di pesanan.', 'admin/produk');
        }
        $this->_hapus_gambar($id);
        $this->Master_model->hapus('produk', array('id_produk' => $id));
        $this->_selesai('success', 'Produk dihapus.', 'admin/produk');
    }

    public function pelanggan()
    {
        $this->_tampil('pelanggan', array('list' => $this->Master_model->get_all('pelanggan')));
    }

    private function _hapus_gambar($pid)
    {
        $g = $this->Master_model->get_where('produk_gambar', array('produk_id' => $pid));
        if ($g && is_file('./uploads/'.$g['nama_gambar'])) unlink('./uploads/'.$g['nama_gambar']);
        $this->Master_model->hapus('produk_gambar', array('produk_id' => $pid));
    }

    private function _cari($tabel, $kunci, $id)
    {
        if (!ctype_digit((string) $id)) show_404();
        $row = $this->Master_model->get_where($tabel, array($kunci => $id));
        if (!$row) show_404();
        return $row;
    }

    private function _selesai($tipe, $teks, $url)
    {
        $this->session->set_flashdata('pesan', '<div class="alert alert-'.$tipe.'">'.html_escape($teks).'</div>');
        redirect($url);
    }

    private function _tampil($view, $data)
    {
        $this->load->view('admin/header');
        $this->load->view('admin/'.$view, $data);
        $this->load->view('admin/footer');
    }
}