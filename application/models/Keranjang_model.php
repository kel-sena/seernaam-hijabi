<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_model extends CI_Model
{
    // ambil keranjang pelanggan, buat jika belum ada
    public function get_keranjang($pelanggan_id)
    {
        $where = array('pelanggan_id' => $pelanggan_id);
        $k = $this->db->get_where('keranjang', $where)->row_array();
        if (!$k) {
            $this->db->insert('keranjang', $where);
            $k = $this->db->get_where('keranjang', $where)->row_array();
        }
        return $k;
    }
public function get_item($keranjang_id)
{
    $this->db->select("keranjang_produk.*, IF(keranjang_produk.warna = '', produk.nama,
        CONCAT(produk.nama, ' - ', keranjang_produk.warna)) AS nama, produk.harga, produk.stok", FALSE);
    $this->db->join('produk', 'produk.id_produk = keranjang_produk.produk_id');
    return $this->db->get_where('keranjang_produk', array('keranjang_id' => $keranjang_id))->result_array();
}

public function get_baris($where)
{
    return $this->db->get_where('keranjang_produk', $where)->row_array();
}

public function simpan($keranjang_id, $produk_id, $warna, $jumlah)
{
    $where = array('keranjang_id' => $keranjang_id, 'produk_id' => $produk_id, 'warna' => $warna);
    if ($this->get_baris($where)) {
        $this->db->update('keranjang_produk', array('jumlah' => $jumlah), $where);
    } else {
        $where['jumlah'] = $jumlah;
        $this->db->insert('keranjang_produk', $where);
    }
    $this->_hitung_total($keranjang_id);
}

public function hapus($keranjang_id, $id_baris)
{
    $this->db->delete('keranjang_produk', array('keranjang_id' => $keranjang_id, 'id_keranjang_produk' => $id_baris));
    $this->_hitung_total($keranjang_id);
}

    private function _hitung_total($keranjang_id)
    {
        $total = 0;
        foreach ($this->get_item($keranjang_id) as $i) {
            $total += $i['harga'] * $i['jumlah'];
        }
        $this->db->update('keranjang', array('total' => $total), array('id_keranjang' => $keranjang_id));
    }
}