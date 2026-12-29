<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_model extends CI_Model
{
    public function get_all($tabel)
    {
        return $this->db->get($tabel)->result_array();
    }

    public function get_where($tabel, $where)
    {
        return $this->db->get_where($tabel, $where)->row_array();
    }

    // id kosong = tambah, ada id = ubah
    public function simpan($tabel, $data, $kunci, $id = null)
    {
        if ($id) {
            $this->db->update($tabel, $data, array($kunci => $id));
            return $id;
        }
        $this->db->insert($tabel, $data);
        return $this->db->insert_id();
    }

    public function hapus($tabel, $where)
    {
        return $this->db->delete($tabel, $where);
    }

    public function dipakai($tabel, $where)
    {
        return $this->db->where($where)->count_all_results($tabel) > 0;
    }
}