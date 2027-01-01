<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('admin_login');
        is_admin_logged_in();
        $this->load->model('Pengiriman_model');
    }

    public function index()
    {
        $list = $this->Pengiriman_model->get_pesanan();
        foreach ($list as &$o) {
            $o['items'] = $this->Pengiriman_model->get_item($o['id_pesanan']);
        }
        unset($o);
        $this->_tampil('pesanan/index', array('list' => $list));
    }

    public function data_kirim()
    {
        $this->_tampil('pesanan/data_kirim', array('list' => $this->Pengiriman_model->get_terkirim()));
    }

    public function input_pengiriman($id = '')
    {
        $o = $this->_cari($id);
        if ($o['status'] !== 'Bayar') show_404();

        $this->form_validation->set_rules('tanggal_kirim', 'Tanggal', 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]');
        $this->form_validation->set_rules('ekspedisi', 'Ekspedisi', 'trim|required|max_length[50]');
        $this->form_validation->set_rules('no_resi', 'No. Resi', 'trim|required|max_length[50]');

        if ($this->form_validation->run()) {
            $this->Pengiriman_model->simpan(array(
                'pesanan_id'    => $id,
                'tanggal_kirim' => $this->input->post('tanggal_kirim'),
                'ekspedisi'     => $this->input->post('ekspedisi'),
                'no_resi'       => $this->input->post('no_resi')));
            $this->session->set_flashdata('pesan', '<div class="alert alert-success">Pengiriman disimpan.</div>');
            redirect('administrator/pesanan');
        }

        $this->load->model('Ongkir_model');
        $this->_tampil('pesanan/input_pengiriman', array(
            'o'      => $o,
            'ongkir' => $this->Ongkir_model->get_all()));
    }

    public function cetak_struk($id = '')
    {
        $this->load->view('administrator/pesanan/cetak_struk', array(
            'o' => $this->_cari($id), 'items' => $this->Pengiriman_model->get_item($id)));
    }

    public function cetak_kirim($id = '')
    {
        $o = $this->_cari($id);
        if (!$o['no_resi']) show_404();
        $this->load->view('administrator/pesanan/cetak_kirim', array(
            'o' => $o, 'items' => $this->Pengiriman_model->get_item($id)));
    }

    private function _cari($id)
    {
        if (!ctype_digit($id)) show_404();
        $o = $this->Pengiriman_model->get_by_id($id);
        if (!$o) show_404();
        return $o;
    }

    private function _tampil($view, $data)
    {
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/'.$view, $data);
        $this->load->view('administrator/templates/footer');
    }
}