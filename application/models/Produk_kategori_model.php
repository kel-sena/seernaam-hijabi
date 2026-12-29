<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_kategori_model extends CI_Model
{
    private $_table = 'kategori';

    public function get_all()
    {
        return $this->db->get($this->_table)->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->_table, array('id_kategori' => $id))->row_array();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }

    public function ubah($id, $data)
    {
        return $this->db->update($this->_table, $data, array('id_kategori' => $id));
    }

    public function hapus($id)
    {
        return $this->db->delete($this->_table, array('id_kategori' => $id));
    }

    public function dipakai($id)
    {
        return $this->db->where('categori_id', $id)->count_all_results('produk') > 0;
    }
}