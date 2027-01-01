<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_laporan_controller extends CI_Controller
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
        $awal  = $this->_tanggal('awal', date('Y-m-01'));
        $akhir = $this->_tanggal('akhir', date('Y-m-d'));
        $data = array('awal' => $awal, 'akhir' => $akhir,
            'list' => $this->Pengiriman_model->laporan($awal, $akhir));
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/laporan/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    private function _tanggal($nama, $default)
    {
        $t = $this->input->get($nama);
        return (is_string($t) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $t)) ? $t : $default;
    }
}