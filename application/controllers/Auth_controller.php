<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pelanggan_model');
        $this->load->model('Kategori_model');
    }

    public function register()
    {
        $this->form_validation->set_rules('nama_pelanggan', 'Nama', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|is_unique[pelanggan.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('telp_pelanggan', 'Telepon', 'trim|required|numeric|max_length[20]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('kota', 'Kota', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('kode_pos', 'Kode Pos', 'trim|required|numeric|max_length[10]');

        if ($this->form_validation->run()) {
            $data = array();
            foreach (array('nama_pelanggan', 'email', 'telp_pelanggan', 'alamat', 'kota', 'kode_pos') as $f) {
                $data[$f] = $this->input->post($f);
            }
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            $this->Pelanggan_model->tambah($data);
            $this->session->set_flashdata('pesan', '<div class="alert alert-success">Pendaftaran berhasil, silakan login.</div>');
            redirect('login');
        }
        $this->_tampil('ecom/register', 'Daftar');
    }

    public function login()
    {
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run()) {
            $p = $this->Pelanggan_model->get_by_email($this->input->post('email'));
            if ($p && password_verify($this->input->post('password'), $p['password'])) {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata(array(
                    'id_pelanggan'   => $p['id_pelanggan'],
                    'nama_pelanggan' => $p['nama_pelanggan']
                ));
                redirect('');
            }
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Email atau password salah.</div>');
            redirect('login');
        }
        $this->_tampil('ecom/login', 'Login');
    }

    public function logout()
    {
        $this->session->unset_userdata(array('id_pelanggan', 'nama_pelanggan'));
        redirect('');
    }

    private function _tampil($view, $judul)
    {
        $data = array('judul' => $judul, 'daftar_kategori' => $this->Kategori_model->get_all());
        $this->load->view('ecom/template/header', $data);
        $this->load->view($view);
        $this->load->view('ecom/template/footer');
    }
}