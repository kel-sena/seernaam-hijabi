<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_auth_controller extends CI_Controller
{
    public function login()
    {
        $this->load->model('Administrator_model');
        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run()) {
            $a = $this->Administrator_model->get_by_username($this->input->post('username'));
            if ($a && password_verify($this->input->post('password'), $a['password'])) {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata('admin_login', $a['id_admin']);
                redirect('administrator');
            }
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Username atau password salah.</div>');
            redirect('administrator/login');
        }
        $this->load->view('administrator/login');
    }

    public function logout()
    {
        $this->session->unset_userdata('admin_login');
        redirect('administrator/login');
    }
}