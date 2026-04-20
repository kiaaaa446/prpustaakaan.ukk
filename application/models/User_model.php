<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function cek_login($username,$password)
    {
        return $this->db->get_where('users',[
            'username'=>$username,
            'password'=>md5($password)
        ]);
    }

    public function register($data)
    {
        return $this->db->insert('users',$data);
    }

    public function tampil_user()
    {
        return $this->db->get('users');
    }

    // ======================
    // AMBIL DATA USER
    // ======================

    public function get_user($id)
    {
        return $this->db
                    ->where('id',$id)
                    ->get('users')
                    ->row();
    }

    // ======================
    // UPDATE USER (INI YANG PENTING)
    // ======================

    public function edit_user($id,$data)
    {
        $this->db->where('id',$id);

        return $this->db->update('users',$data);
    }

}