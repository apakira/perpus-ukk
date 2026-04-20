<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota_model extends CI_Model {

  private $table = 'anggota';

  public function get_all(){
    return $this->db->get($this->table)->result();
  }

  public function get_by_id($id){
    return $this->db->get_where($this->table, ['id_anggota' => $id])->row();
  }

  // 🔍 SEARCH
  public function search($keyword){

    $this->db->like('nama_anggota', $keyword);
    $this->db->or_like('nis', $keyword);
    $this->db->or_like('kelas', $keyword);
    $this->db->or_like('jurusan', $keyword);

    return $this->db->get($this->table)->result();
  }

  public function insert($data){
    return $this->db->insert($this->table, $data);
  }

  public function update($id, $data){
    return $this->db->where('id_anggota', $id)
                    ->update($this->table, $data);
  }

  public function delete($id){
    return $this->db->where('id_anggota', $id)
                    ->delete($this->table);
  }
}