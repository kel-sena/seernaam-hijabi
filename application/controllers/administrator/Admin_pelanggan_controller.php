<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_pelanggan_controller extends CI_Controller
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
        $data = array('list' => $this->Administrator_model->get_pelanggan());
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pelanggan/index', $data);
        $this->load->view('administrator/templates/footer');
    }
}