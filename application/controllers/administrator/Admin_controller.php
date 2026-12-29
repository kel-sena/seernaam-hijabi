<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('admin_login');
        is_admin_logged_in();
        $this->load->model('Admin_model');
    }

    public function index()
    {
        $this->_tampil('dashboard', array(
            'produk'    => $this->Admin_model->jumlah('produk'),
            'pelanggan' => $this->Admin_model->jumlah('pelanggan'),
            'pesanan'   => $this->Admin_model->jumlah('pesanan')));
    }

    public function pesanan()
    {
        $list = $this->Admin_model->get_pesanan();
        foreach ($list as &$o) {
            $o['items'] = $this->Admin_model->get_item($o['id_pesanan']);
        }
        unset($o);
        $this->_tampil('pesanan', array('list' => $list));
    }

    public function kirim($id = '')
    {
        $o = $this->_cari($id);
        if ($o['status'] !== 'Bayar') show_404();

        $this->form_validation->set_rules('tanggal_kirim', 'Tanggal', 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]');
        $this->form_validation->set_rules('ekspedisi', 'Ekspedisi', 'trim|required|max_length[50]');
        $this->form_validation->set_rules('no_resi', 'No. Resi', 'trim|required|max_length[50]');

        if ($this->form_validation->run()) {
            $this->Admin_model->simpan_kirim(array(
                'pesanan_id'    => $id,
                'tanggal_kirim' => $this->input->post('tanggal_kirim'),
                'ekspedisi'     => $this->input->post('ekspedisi'),
                'no_resi'       => $this->input->post('no_resi')));
            $this->session->set_flashdata('pesan', '<div class="alert alert-success">Pengiriman disimpan.</div>');
            redirect('admin/pesanan');
        }
        $this->_tampil('kirim', array('o' => $o));
    }

    public function struk($id = '')
    {
        $this->load->view('admin/cetak', array(
            'judul' => 'Struk', 'o' => $this->_cari($id), 'items' => $this->Admin_model->get_item($id)));
    }

    public function surat($id = '')
    {
        $o = $this->_cari($id);
        if (!$o['no_resi']) show_404();
        $this->load->view('admin/cetak', array(
            'judul' => 'Surat Jalan', 'o' => $o, 'items' => $this->Admin_model->get_item($id)));
    }

    public function laporan()
    {
        $awal  = $this->_tanggal('awal', date('Y-m-01'));
        $akhir = $this->_tanggal('akhir', date('Y-m-d'));
        $this->_tampil('laporan', array(
            'awal' => $awal, 'akhir' => $akhir, 'list' => $this->Admin_model->laporan($awal, $akhir)));
    }

    private function _tanggal($nama, $default)
    {
        $t = $this->input->get($nama);
        return (is_string($t) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $t)) ? $t : $default;
    }

    private function _cari($id)
    {
        if (!ctype_digit($id)) show_404();
        $o = $this->Admin_model->get_by_id($id);
        if (!$o) show_404();
        return $o;
    }

    private function _tampil($view, $data)
    {
        $this->load->view('admin/header');
        $this->load->view('admin/'.$view, $data);
        $this->load->view('admin/footer');
    }
}