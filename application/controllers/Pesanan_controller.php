<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
        $this->load->model('pembayaran_model');
        $this->load->model('pengiriman_model');
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            die;
        }
    }

    // ===== HISTORI PESANAN =====
    public function index()
    {
        $pelanggan_id = $this->session->userdata('id');
        $pesanan = $this->pesanan_model->get_by_pelanggan($pelanggan_id);

        if (!$pesanan) {
            $this->session->set_flashdata('message', '<div class="alert alert-info">Anda belum memiliki pesanan.</div>');
            redirect('keranjang');
            return;
        }

        $data['pesanan'] = [];
        foreach ($pesanan as $item) {
            $pesanan_produk = $this->pesanan_produk_model->get_by_id_pesanan($item['id_pesanan']);
            $produk_data = [];

            foreach ($pesanan_produk as $produk_item) {
                $produk = $this->produk_model->get_by_id($produk_item['produk_id']);
                if ($produk) {
                    $gambar = $this->produk_gambar_model->get_by_produk_id($produk_item['produk_id']);
                    $produk_item['harga']       = $produk['harga'];
                    $produk_item['nama_produk'] = $produk['nama'];
                    $produk_item['gambar']      = !empty($gambar)
                        ? base_url('uploads/produk/' . $gambar[0]['nama_gambar'])
                        : null;
                    $produk_data[] = $produk_item;
                }
            }

            $bayar = $this->pembayaran_model->get_by_pesanan($item['id_pesanan']);
            $item['status_pembayaran'] = $bayar ? $bayar['status'] : null;
            $item['pengiriman'] = $this->pengiriman_model->get_by_pesanan($item['id_pesanan']);

            $item['produk'] = $produk_data;
            $data['pesanan'][] = $item;
        }

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }

    // ===== CHECKOUT =====
    public function tambah_pesanan()
    {
        $pelanggan_id = $this->session->userdata('id');
        $id_keranjang = (string) $this->input->post('keranjang_id');

        if (!ctype_digit($id_keranjang)) {
            show_404();
            return;
        }

        $keranjang = $this->keranjang_model->getKeranjangByIdAndPelanggan($id_keranjang, $pelanggan_id);
        if (!$keranjang) {
            $this->_gagal('Keranjang tidak ditemukan.');
            return;
        }

        $keranjang_produk = $this->keranjang_produk_model->get_by_keranjang($id_keranjang);
        if (!$keranjang_produk) {
            $this->_gagal('Keranjang masih kosong.');
            return;
        }

        // cek stok dan hitung ulang total di server
        $total = 0;
        foreach ($keranjang_produk as $item) {
            $produk = $this->produk_model->get_by_id($item['produk_id']);
            if (!$produk || $item['jumlah'] < 1 || $produk['stok'] < $item['jumlah']) {
                $this->_gagal('Stok produk tidak cukup.');
                return;
            }
            $total += $produk['harga'] * $item['jumlah'];
        }

        $this->db->trans_start();

        $id_pesanan = $this->pesanan_model->tambah([
            'pelanggan_id'    => $pelanggan_id,
            'tanggal_pesanan' => date('Y-m-d H:i:s'),
            'total_pesanan'   => $total,
        ]);

        foreach ($keranjang_produk as $item) {
            $this->pesanan_produk_model->tambah([
                'pesanan_id' => $id_pesanan,
                'produk_id'  => $item['produk_id'],
                'jumlah'     => $item['jumlah'],
            ]);
            $produk = $this->produk_model->get_by_id($item['produk_id']);
            $this->produk_model->ubah(['stok' => $produk['stok'] - $item['jumlah']], $item['produk_id']);
        }

        $this->keranjang_produk_model->hapus_by_keranjang($id_keranjang);
        $this->keranjang_model->hapus($id_keranjang);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->_gagal('Gagal menambahkan pesanan.');
            return;
        }

        $this->session->set_flashdata('message', '<div class="alert alert-success">Pesanan berhasil dibuat.</div>');
        redirect('pesanan');
    }

    private function _gagal($pesan)
    {
        $this->session->set_flashdata('message', '<div class="alert alert-danger">' . $pesan . '</div>');
        redirect('keranjang');
    }
}