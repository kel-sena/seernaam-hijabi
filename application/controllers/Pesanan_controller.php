<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_controller extends CI_Controller
{
    private $_pid;

    public function __construct()
    {
        parent::__construct();
        $this->_pid = $this->session->userdata('id_pelanggan');
        if (!$this->_pid) redirect('login');
        $this->load->model(array('Pesanan_model', 'Keranjang_model', 'Kategori_model'));
    }

    public function checkout()
    {
        if ($this->input->method() !== 'post') redirect('keranjang');
        $k = $this->Keranjang_model->get_keranjang($this->_pid);
        $items = $this->Keranjang_model->get_item($k['id_keranjang']);
        if (!$items) redirect('keranjang');

        $id = $this->Pesanan_model->checkout($this->_pid, $k['id_keranjang'], $items);
        if (!$id) {
            $this->_pesan('danger', 'Checkout ditolak, stok tidak cukup.');
            redirect('keranjang');
        }
        $this->_pesan('success', 'Pesanan dibuat, silakan bayar.');
        redirect('pesanan/'.$id);
    }

    public function index()
    {
        $this->_tampil('ecom/pesanan', array(
            'judul' => 'Pesanan Saya', 'pesanan' => $this->Pesanan_model->get_all($this->_pid)));
    }

    public function detail($id = '')
    {
        $pesanan = $this->_cari($id);
        $this->_tampil('ecom/pembayaran', array(
            'judul' => 'Pesanan #'.$id, 'o' => $pesanan, 'items' => $this->Pesanan_model->get_item($id)));
    }

    public function bayar($id = '')
    {
        $o = $this->_cari($id);
        if ($this->input->method() !== 'post' || $o['status'] === 'Bayar') redirect('pesanan/'.$id);

        $this->load->library('upload', array(
            'upload_path'   => './uploads/bukti/',
            'allowed_types' => 'jpg|jpeg|png|pdf',
            'max_size'      => 2048,
            'encrypt_name'  => TRUE
        ));

        if ($this->upload->do_upload('bukti')) {
            $this->Pesanan_model->bayar(array(
                'pesanan_id'  => $id,
                'total_bayar' => $o['total_pesanan'],
                'bukti_bayar' => $this->upload->data('file_name'),
                'status'      => 'Bayar'
            ));
            $this->_pesan('success', 'Bukti bayar berhasil diunggah.');
        } else {
            $this->_pesan('danger', $this->upload->display_errors('', ''));
        }
        redirect('pesanan/'.$id);
    }

    private function _cari($id)
    {
        if (!ctype_digit($id)) show_404();
        $o = $this->Pesanan_model->get_by_id($id, $this->_pid);
        if (!$o) show_404();
        return $o;
    }

    private function _pesan($tipe, $teks)
    {
        $this->session->set_flashdata('pesan', '<div class="alert alert-'.$tipe.'">'.$teks.'</div>');
    }

    private function _tampil($view, $data)
    {
        $data['daftar_kategori'] = $this->Kategori_model->get_all();
        $this->load->view('ecom/template/header', $data);
        $this->load->view($view, $data);
        $this->load->view('ecom/template/footer');
    }
}