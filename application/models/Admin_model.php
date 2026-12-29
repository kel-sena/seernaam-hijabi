<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model
{
    public function get_admin($username)
    {
        return $this->db->get_where('administrator', array('username' => $username))->row_array();
    }

    public function jumlah($tabel)
    {
        return $this->db->count_all($tabel);
    }

    private function _pilih()
    {
        $this->db->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.telp_pelanggan,
            pelanggan.alamat, pelanggan.kota, pelanggan.kode_pos, pembayaran.status,
            pembayaran.bukti_bayar, pengiriman.tanggal_kirim, pengiriman.ekspedisi, pengiriman.no_resi');
        $this->db->from('pesanan');
        $this->db->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.pelanggan_id');
        $this->db->join('pembayaran', 'pembayaran.pesanan_id = pesanan.id_pesanan', 'left');
        $this->db->join('pengiriman', 'pengiriman.pesanan_id = pesanan.id_pesanan', 'left');
        $this->db->order_by('pesanan.id_pesanan', 'DESC');
    }

    public function get_pesanan()
    {
        $this->_pilih();
        return $this->db->get()->result_array();
    }

    public function get_by_id($id)
    {
        $this->_pilih();
        $this->db->where('pesanan.id_pesanan', $id);
        return $this->db->get()->row_array();
    }

    public function get_item($id)
    {
        $this->db->select('pesanan_produk.*, produk.nama');
        $this->db->join('produk', 'produk.id_produk = pesanan_produk.produk_id');
        return $this->db->get_where('pesanan_produk', array('pesanan_id' => $id))->result_array();
    }

    public function simpan_kirim($data)
    {
        return $this->db->replace('pengiriman', $data);
    }

    // penjualan = pesanan yang sudah dibayar
    public function laporan($awal, $akhir)
    {
        $this->_pilih();
        $this->db->where('pembayaran.status', 'Bayar');
        $this->db->where('pesanan.tanggal_pesanan >=', $awal.' 00:00:00');
        $this->db->where('pesanan.tanggal_pesanan <=', $akhir.' 23:59:59');
        return $this->db->get()->result_array();
    }
}