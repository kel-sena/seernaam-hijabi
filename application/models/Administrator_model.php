<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Administrator_model extends CI_Model
{
    public function get_by_username($username)
    {
        return $this->db->get_where('administrator', array('username' => $username))->row_array();
    }

    public function jumlah($tabel)
    {
        return $this->db->count_all($tabel);
    }

    public function get_pelanggan()
    {
        return $this->db->get('pelanggan')->result_array();
    }
}