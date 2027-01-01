<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model
{
    public function checkout($pelanggan_id, $keranjang_id, $items)
    {
        $total = 0;
        foreach ($items as $i) {
            $total += $i['harga'] * $i['jumlah'];   // dihitung di server
        }

        $this->db->trans_begin();
        $this->db->insert('pesanan', array(
            'pelanggan_id'    => $pelanggan_id,
            'total_pesanan'   => $total,
            'tanggal_pesanan' => date('Y-m-d H:i:s')
        ));
        $id = $this->db->insert_id();

        foreach ($items as $i) {
            // stok hanya berkurang kalau masih cukup
            $this->db->set('stok', 'stok - '.(int) $i['jumlah'], FALSE);
            $this->db->where('id_produk', $i['produk_id']);
            $this->db->where('stok >=', (int) $i['jumlah']);
            $this->db->update('produk');
            if ($this->db->affected_rows() == 0) {
                $this->db->trans_rollback();
                return false;
            }
            $this->db->insert('pesanan_produk', array(
                'pesanan_id' => $id, 'produk_id' => $i['produk_id'],
                'jumlah' => $i['jumlah'], 'harga' => $i['harga'], 'warna' => $i['warna']));
        }

        $this->db->delete('keranjang_produk', array('keranjang_id' => $keranjang_id));
        $this->db->update('keranjang', array('total' => 0), array('id_keranjang' => $keranjang_id));

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return false;
        }
        $this->db->trans_commit();
        return $id;
    }

    private function _pilih($pelanggan_id)
    {
        $this->db->select('pesanan.*, pembayaran.status, pengiriman.ekspedisi,
            pengiriman.no_resi, pengiriman.tanggal_kirim');
        $this->db->from('pesanan');
        $this->db->join('pembayaran', 'pembayaran.pesanan_id = pesanan.id_pesanan', 'left');
        $this->db->join('pengiriman', 'pengiriman.pesanan_id = pesanan.id_pesanan', 'left');
        $this->db->where('pesanan.pelanggan_id', $pelanggan_id);
    }

    public function get_all($pelanggan_id)
    {
        $this->_pilih($pelanggan_id);
        $this->db->order_by('id_pesanan', 'DESC');
        return $this->db->get()->result_array();
    }

    // hanya pesanan milik pelanggan yang login
    public function get_by_id($id, $pelanggan_id)
    {
        $this->_pilih($pelanggan_id);
        $this->db->where('pesanan.id_pesanan', $id);
        return $this->db->get()->row_array();
    }

    public function get_item($id)
    {
        $this->db->select("pesanan_produk.*, IF(pesanan_produk.warna = '', produk.nama,
    CONCAT(produk.nama, ' - ', pesanan_produk.warna)) AS nama", FALSE);
        $this->db->join('produk', 'produk.id_produk = pesanan_produk.produk_id');
        return $this->db->get_where('pesanan_produk', array('pesanan_id' => $id))->result_array();
    }

    public function bayar($data)
    {
        return $this->db->replace('pembayaran', $data);
    }
}