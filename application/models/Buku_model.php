<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_model extends CI_Model {

    // ======================
    // TAMPIL SEMUA BUKU
    // ======================

    public function tampil_data()
    {
        return $this->db->get('buku');
    }

    // ======================
    // TAMBAH BUKU
    // ======================

    public function tambah_buku($data)
    {
        return $this->db->insert('buku',$data);
    }

    // ======================
    // HAPUS BUKU
    // ======================

    public function hapus_buku($id)
    {
        $this->db->where('id',$id);
        $this->db->delete('buku');
    }

    // ======================
    // EDIT BUKU
    // ======================

    public function edit_buku($id,$data)
    {
        $this->db->where('id',$id);
        $this->db->update('buku',$data);
    }

    // ======================
    // GET SATU BUKU
    // ======================

    public function get_buku($id)
    {
        $this->db->where('id',$id);
        return $this->db->get('buku')->row();
    }

    // ======================
    // PENCARIAN BUKU (INI YANG PENTING)
    // ======================

    public function cari_buku($keyword)
    {
        $this->db->like('judul',$keyword);
        $this->db->or_like('pengarang',$keyword);
        $this->db->or_like('penerbit',$keyword);

        return $this->db->get('buku');
    }

}