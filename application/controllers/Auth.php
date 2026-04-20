<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    // ======================
    // HALAMAN LOGIN
    // ======================
    public function index()
    {
        $this->load->view('login');
    }

    // ======================
    // PROSES LOGIN
    // ======================
    public function proses_login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $cek = $this->User_model
                    ->cek_login($username,$password)
                    ->row();

        if($cek){

            $data_session = array(
                'id' => $cek->id,
                'nama' => $cek->nama,
                'role' => $cek->role,
                'status' => 'login'
            );

            $this->session->set_userdata($data_session);

            if($cek->role == 'admin'){
                redirect('Admin');
            }else{
                redirect('User');
            }

        }else{

            echo "Login gagal! Username atau password salah.";

        }

    }

    // ======================
    // HALAMAN REGISTER
    // ======================
    public function register()
    {
        $this->load->view('register');
    }

    // ======================
    // 🔥 PROSES REGISTER (SUDAH FIX)
    // ======================
    public function proses_register()
    {

        $data = array(

            'nis' => $this->input->post('nis'),
            'nama' => $this->input->post('nama'),
            'kelas' => $this->input->post('kelas'),
            'jurusan' => $this->input->post('jurusan'),
            'no_telp' => $this->input->post('no_telp'),

            'username' => $this->input->post('username'),
            'password' => md5($this->input->post('password')),
            'role' => 'user'

        );

        $this->User_model->register($data);

        redirect('Auth');

    }

    // ======================
    // LOGOUT
    // ======================
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('Auth');
    }

}