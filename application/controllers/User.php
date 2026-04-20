<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Buku_model');
        $this->load->model('Transaksi_model');

        if($this->session->userdata('role') != 'user'){
            redirect('Auth');
        }
    }

    // ======================
    // DASHBOARD + GRAFIK
    // ======================
    public function index()
    {
        $user_id = $this->session->userdata('id');

        $data['jumlah_buku'] = $this->db->count_all('buku');

        $this->db->where('user_id', $user_id);
        $data['jumlah_pinjam'] = $this->db->count_all_results('transaksi');

        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'dikembalikan');
        $data['jumlah_kembali'] = $this->db->count_all_results('transaksi');

        $this->db->reset_query();

        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'dipinjam');
        $data['dipinjam'] = $this->db->count_all_results('transaksi');

        $this->db->reset_query();

        $this->db->where('user_id', $user_id);
        $this->db->where('status', 'dikembalikan');
        $data['dikembalikan'] = $this->db->count_all_results('transaksi');

        $this->load->view('user_dashboard', $data);
    }

    // ======================
    // DAFTAR BUKU
    // ======================
    public function buku()
    {
        $keyword = $this->input->post('keyword');

        if($keyword){
            $data['buku'] = $this->Buku_model->cari_buku($keyword)->result();
        }else{
            $data['buku'] = $this->Buku_model->tampil_data()->result();
        }

        $this->load->view('user_buku',$data);
    }

    // ======================
    // RIWAYAT
    // ======================
    public function riwayat()
    {
        $user_id = $this->session->userdata('id');

        $data['transaksi'] = $this->Transaksi_model->riwayat_user($user_id)->result();

        $this->load->view('user_riwayat_pinjam',$data);
    }

    // ======================
    // PINJAM
    // ======================
    public function pinjam()
    {
        $data['buku'] = $this->Buku_model->tampil_data()->result();

        $this->load->view('user_pinjam',$data);
    }

    public function proses_pinjam($id_buku)
    {
        $data = [
            'user_id' => $this->session->userdata('id'),
            'buku_id' => $id_buku,
            'tgl_pinjam' => date('Y-m-d'),
            'status' => 'dipinjam'
        ];

        $this->Transaksi_model->tambah_transaksi($data);

        redirect('User/riwayat');
    }

    // ======================
    // KEMBALIKAN
    // ======================
    public function kembalikan($id)
    {
        $data = [
            'tgl_kembali' => date('Y-m-d'),
            'status' => 'dikembalikan'
        ];

        $this->Transaksi_model->kembalikan_buku($id,$data);

        redirect('User/riwayat');
    }
}