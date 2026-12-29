<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    private $_table = 'produk';

    private function _pilih()
    {
        // ambil produk + nama kategori + satu gambar
        $this->db->select('produk.*, kategori.nama AS nama_kategori,
            (SELECT nama_gambar FROM produk_gambar WHERE produk_id = produk.id_produk LIMIT 1) AS gambar', FALSE);
        $this->db->from($this->_table);
        $this->db->join('kategori', 'kategori.id_kategori = produk.categori_id');
    }

    public function get_all($kategori_id = null, $cari = '')
    {
        $this->_pilih();
        if ($kategori_id !== null) {
            $this->db->where('produk.categori_id', $kategori_id);
        }
        if ($cari !== '') {
            $this->db->group_start()
                ->like('produk.nama', $cari)
                ->or_like('produk.deskripsi', $cari)
                ->group_end();
        }
        return $this->db->get()->result_array();
    }

    public function get_by_id($id)
    {
        $this->_pilih();
        $this->db->where('produk.id_produk', $id);
        return $this->db->get()->row_array();
    }
      public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        return $this->db->insert_id();
    }

    public function ubah($id, $data)
    {
        return $this->db->update($this->_table, $data, array('id_produk' => $id));
    }

    public function hapus($id)
    {
        return $this->db->delete($this->_table, array('id_produk' => $id));
    }

    public function dipesan($id)
    {
        return $this->db->where('produk_id', $id)->count_all_results('pesanan_produk') > 0;
    }  
}
