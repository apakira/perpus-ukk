<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

  public function cek_login($username, $password){
    return $this->db->get_where('users', [
      'username' => $username,
      'password' => $password
    ])->row();
  }

  public function get_all_user(){
    return $this->db->where('role', 'user')
                    ->get('users')
                    ->result();
  }

  public function get_profile($id_anggota){
    $this->db->select('users.username, users.role, anggota.*');
    $this->db->from('users');
    $this->db->join('anggota', 'anggota.id_anggota = users.id_anggota');
    $this->db->where('users.id_anggota', $id_anggota);
    return $this->db->get()->row();
}
}
