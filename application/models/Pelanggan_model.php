<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan_model extends CI_Model
{
    private $_table = 'pelanggan';

    public function get_by_email($email)
    {
        return $this->db->get_where($this->_table, array('email' => $email))->row_array();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }
}