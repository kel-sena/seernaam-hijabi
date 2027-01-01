<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_gambar_model extends CI_Model
{
    private $_table = 'produk_gambar';

    public function simpan($produk_id, $nama)
    {
        return $this->db->insert($this->_table, array('produk_id' => $produk_id, 'nama_gambar' => $nama));
    }

    // hapus file dan datanya
    public function hapus($produk_id)
    {
        $where = array('produk_id' => $produk_id);
        foreach ($this->db->get_where($this->_table, $where)->result_array() as $g) {
            if (is_file('./uploads/'.$g['nama_gambar'])) unlink('./uploads/'.$g['nama_gambar']);
        }
        return $this->db->delete($this->_table, $where);
    }
}