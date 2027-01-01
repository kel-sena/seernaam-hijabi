<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_dashboard_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('admin_login');
        is_admin_logged_in();
        $this->load->model('Administrator_model');
    }

    public function index()
    {
        $data = array(
            'produk'    => $this->Administrator_model->jumlah('produk'),
            'pelanggan' => $this->Administrator_model->jumlah('pelanggan'),
            'pesanan'   => $this->Administrator_model->jumlah('pesanan'));
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/dashboard', $data);
        $this->load->view('administrator/templates/footer');
    }
}