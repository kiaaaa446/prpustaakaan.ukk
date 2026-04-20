<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {

    // ======================
    // SEMUA TRANSAKSI (ADMIN)
    // ======================
    public function semua_transaksi()
    {
        $this->db->select('
            transaksi.*,
            users.nis,
            users.nama,
            users.kelas,
            users.jurusan,
            buku.judul,
            buku.penerbit,
            buku.cover
        ');

        $this->db->from('transaksi');

        $this->db->join(
            'users',
            'users.id = transaksi.user_id'
        );

        $this->db->join(
            'buku',
            'buku.id = transaksi.buku_id'
        );

        return $this->db->get();
    }

    // ======================
    // RIWAYAT USER (🔥 FIX COVER)
    // ======================
    public function riwayat_user($user_id)
    {
        $this->db->select('
            transaksi.id,
            transaksi.user_id,
            transaksi.buku_id,
            transaksi.tgl_pinjam,
            transaksi.tgl_kembali,
            transaksi.status,
            transaksi.denda,
            buku.judul,
            buku.penerbit,
            buku.cover
        ');

        $this->db->from('transaksi');

        $this->db->join(
            'buku',
            'buku.id = transaksi.buku_id'
        );

        $this->db->where(
            'transaksi.user_id',
            $user_id
        );

        return $this->db->get();
    }

    // ======================
    // TAMBAH TRANSAKSI
    // ======================
    public function tambah_transaksi($data)
    {
        return $this->db->insert('transaksi',$data);
    }

    // ======================
    // HAPUS TRANSAKSI
    // ======================
    public function hapus_transaksi($id)
    {
        $this->db->where('id',$id);
        $this->db->delete('transaksi');
    }

    // ======================
    // KEMBALIKAN BUKU (USER)
    // ======================
    public function kembalikan_buku($id,$data)
    {
        $this->db->where('id',$id);
        $this->db->update('transaksi',$data);
    }

    // ======================
    // SETUJUI ADMIN + DENDA
    // ======================
    public function setujui_kembali($id)
    {
        $transaksi = $this->db
            ->get_where('transaksi',['id'=>$id])
            ->row();

        $tgl_kembali = date('Y-m-d');

        $tgl_pinjam = strtotime($transaksi->tgl_pinjam);
        $tgl_kembali_fix = strtotime($tgl_kembali);

        $selisih = ($tgl_kembali_fix - $tgl_pinjam) / (60*60*24);

        $maks = 7;

        if($selisih > $maks){
            $telat = $selisih - $maks;
            $denda = $telat * 1000;
        }else{
            $denda = 0;
        }

        $data = array(
            'status' => 'dikembalikan',
            'tgl_kembali' => $tgl_kembali,
            'denda' => $denda
        );

        $this->db->where('id',$id);
        $this->db->update('transaksi',$data);
    }

    // ======================
    // FILTER LAPORAN (ASLI)
    // ======================
    public function laporan_tanggal($tgl1,$tgl2)
    {
        $this->db->select('transaksi.*, users.nama, buku.judul, buku.cover');

        $this->db->from('transaksi');

        $this->db->join(
            'users',
            'users.id = transaksi.user_id'
        );

        $this->db->join(
            'buku',
            'buku.id = transaksi.buku_id'
        );

        $this->db->where(
            'transaksi.tgl_pinjam >=',
            $tgl1
        );

        $this->db->where(
            'transaksi.tgl_pinjam <=',
            $tgl2
        );

        return $this->db->get();
    }

    // ======================
    // FILTER LAPORAN FIX
    // ======================
    public function laporan_tanggal_fix($tgl1,$tgl2)
    {
        $this->db->select('transaksi.*, users.nama, buku.judul, buku.cover');

        $this->db->from('transaksi');

        $this->db->join('users','users.id = transaksi.user_id');
        $this->db->join('buku','buku.id = transaksi.buku_id');

        $this->db->where('DATE(transaksi.tgl_pinjam) >=', $tgl1);
        $this->db->where('DATE(transaksi.tgl_pinjam) <=', $tgl2);

        return $this->db->get();
    }

    // ======================
    // DETAIL TRANSAKSI
    // ======================
    public function detail_transaksi($id)
    {
        $this->db->select('
            transaksi.*,
            users.nis,
            users.nama,
            users.kelas,
            users.jurusan,
            buku.judul,
            buku.penerbit,
            buku.cover
        ');

        $this->db->from('transaksi');

        $this->db->join(
            'users',
            'users.id = transaksi.user_id'
        );

        $this->db->join(
            'buku',
            'buku.id = transaksi.buku_id'
        );

        $this->db->where(
            'transaksi.id',
            $id
        );

        return $this->db->get();
    }

}