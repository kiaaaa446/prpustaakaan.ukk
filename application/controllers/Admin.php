<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()  
    {
        parent::__construct();

        $this->load->model('Buku_model');
        $this->load->model('User_model');
        $this->load->model('Transaksi_model');

        if($this->session->userdata('role') != 'admin'){
            redirect('Auth');
        }
    }

    // ======================
    // DASHBOARD
    // ======================
    public function index()
    {
        $data['jumlah_user'] = $this->db
            ->where('role','user')
            ->count_all_results('users');

        $data['jumlah_buku'] = $this->db->count_all('buku');
        $data['jumlah_transaksi'] = $this->db->count_all('transaksi');

        $this->load->view('admin_dashboard',$data);
    }

    // ======================
    // KELOLA BUKU
    // ======================
    public function buku()
    {
        $keyword = $this->input->post('keyword');

        if($keyword){
            $data['buku'] = $this->Buku_model->cari_buku($keyword)->result();
        }else{
            $data['buku'] = $this->Buku_model->tampil_data()->result();
        }

        $this->load->view('kelola_buku',$data);
    }

    // 🔥 TAMBAH BUKU (DITAMBAH COVER SAJA)
    public function tambah_buku()
    {

        // CONFIG UPLOAD COVER
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048;

        $this->load->library('upload', $config);

        // CEK UPLOAD COVER
        if($this->upload->do_upload('cover')){

            $upload_data = $this->upload->data();
            $cover = $upload_data['file_name'];

        }else{

            $cover = '';

        }

        $data = array(
            'judul' => $this->input->post('judul'),
            'pengarang' => $this->input->post('pengarang'),
            'penerbit' => $this->input->post('penerbit'),
            'tahun' => $this->input->post('tahun'),
            'stok' => $this->input->post('stok'),

            // TAMBAHAN COVER
            'cover' => $cover
        );

        $this->Buku_model->tambah_buku($data);
        redirect('Admin/buku');
    }

    public function hapus_buku($id)
    {
        $this->Buku_model->hapus_buku($id);
        redirect('Admin/buku');
    }

    public function edit_buku($id)
    {
        $data['buku'] = $this->Buku_model->get_buku($id);
        $this->load->view('edit_buku',$data);
    }

    public function update_buku()
    {
        $id = $this->input->post('id');

        $data = array(
            'judul' => $this->input->post('judul'),
            'pengarang' => $this->input->post('pengarang'),
            'penerbit' => $this->input->post('penerbit'),
            'tahun' => $this->input->post('tahun'),
            'stok' => $this->input->post('stok')
        );

        $this->Buku_model->edit_buku($id,$data);
        redirect('Admin/buku');
    }

    // ======================
    // KELOLA ANGGOTA
    // ======================
    public function anggota()
    {
        $kelas   = $this->input->post('kelas');
        $jurusan = $this->input->post('jurusan');
        $keyword = $this->input->post('keyword');

        $this->db->from('users');

        $this->db->where('role','user');

        if($kelas){
            $this->db->where('kelas',$kelas);
        }

        if($jurusan){
            $this->db->where('jurusan',$jurusan);
        }

        if($keyword){
            $this->db->like('nama',$keyword);
        }

        $data['user'] = $this->db->get()->result();
        $this->load->view('kelola_anggota',$data);
    }

    public function tambah_anggota()
    {
        $data = array(
            'nis' => $this->input->post('nis'),
            'nama' => $this->input->post('nama'),
            'kelas' => $this->input->post('kelas'),
            'jurusan' => $this->input->post('jurusan'),
            'no_telp' => $this->input->post('no_telp'),
            'role' => 'user'
        );

        $this->db->insert('users',$data);
        redirect('Admin/anggota');
    }

    public function hapus_user($id)
    {
        $this->db->delete('users',['id'=>$id]);
        redirect('Admin/anggota');
    }

    public function edit_user($id)
    {
        $data['user'] = $this->User_model->get_user($id);
        $this->load->view('edit_anggota',$data);
    }

    public function update_user()
    {
        $id = $this->input->post('id');

        $data = array(
            'nis' => $this->input->post('nis'),
            'nama' => $this->input->post('nama'),
            'kelas' => $this->input->post('kelas'),
            'jurusan' => $this->input->post('jurusan'),
            'no_telp' => $this->input->post('no_telp')
        );

        $this->User_model->edit_user($id,$data);
        redirect('Admin/anggota');
    }

    // ======================
    // TRANSAKSI
    // ======================
    public function transaksi()
    {
        $keyword = $this->input->post('keyword');

        $this->db->select('
            transaksi.*,
            users.nis,
            users.nama,
            users.kelas,
            users.jurusan,
            buku.judul,
            buku.penerbit
        ');

        $this->db->from('transaksi');
        $this->db->join('users','users.id = transaksi.user_id');
        $this->db->join('buku','buku.id = transaksi.buku_id');

        if($keyword){
            $this->db->group_start();
            $this->db->like('users.nama',$keyword);
            $this->db->or_like('buku.judul',$keyword);
            $this->db->or_like('transaksi.status',$keyword);
            $this->db->group_end();
        }

        $data['transaksi'] = $this->db->get()->result();

        $data['user'] = $this->User_model->tampil_user()->result();
        $data['buku'] = $this->Buku_model->tampil_data()->result();

        $this->load->view('kelola_transaksi',$data);
    }

    public function tambah_transaksi()
    {
        $data = array(
            'user_id' => $this->input->post('user_id'),
            'buku_id' => $this->input->post('buku_id'),
            'tgl_pinjam' => $this->input->post('tgl_pinjam'),
            'tgl_kembali' => $this->input->post('tgl_kembali'),
            'status' => $this->input->post('status'),
            'denda' => 0
        );

        $this->Transaksi_model->tambah_transaksi($data);
        redirect('Admin/transaksi');
    }

    public function hapus_transaksi($id)
    {
        $this->Transaksi_model->hapus_transaksi($id);
        redirect('Admin/transaksi');
    }

    public function setujui_kembali($id)
    {
        $this->Transaksi_model->setujui_kembali($id);
        redirect('Admin/transaksi');
    }

    public function detail_transaksi($id)
    {
        $data['transaksi'] = $this->Transaksi_model
            ->detail_transaksi($id)
            ->row();

        $this->load->view('detail_transaksi',$data);
    }

    // ======================
    // LAPORAN
    // ======================
    public function laporan()
    {
        $tgl1 = $this->input->post('tgl_pinjam');
        $tgl2 = $this->input->post('tgl_kembali');

        $this->db->select('transaksi.*, users.nama, buku.judul');
        $this->db->from('transaksi');
        $this->db->join('users','users.id = transaksi.user_id');
        $this->db->join('buku','buku.id = transaksi.buku_id');

        if(!empty($tgl1) && !empty($tgl2)){

            $this->db->where("
                DATE(transaksi.tgl_pinjam)
                BETWEEN '$tgl1'
                AND '$tgl2'
            ");

        }

        $data['transaksi'] = $this->db->get()->result();

        $this->load->view('laporan_peminjaman',$data);
    }

    public function cetak_laporan()
    {
        $data['transaksi'] = $this->Transaksi_model
            ->semua_transaksi()
            ->result();

        $this->load->view('cetak_laporan',$data);
    }

    public function cetak_kartu($id)
    {
        $data['user'] = $this->User_model->get_user($id);
        $this->load->view('kartu_anggota',$data);
    }

}