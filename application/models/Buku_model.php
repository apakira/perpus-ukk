<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_model extends CI_Model {

  public function get_all(){
    return $this->db->get('buku')->result();
  }

  public function get_by_id($id){
    return $this->db->get_where('buku', ['id_buku' => $id])->row();
  }

  public function insert($data){
    return $this->db->insert('buku', $data);
  }

  public function update($id, $data){
    $this->db->where('id_buku', $id);
    return $this->db->update('buku', $data);
  }

  public function delete($id){
    // Opsional: Hapus file fisik dari folder saat data dihapus
    $buku = $this->get_by_id($id);
    if ($buku->gambar != 'default.jpg') {
        unlink('./assets/uploads/bukubuku/' . $buku->gambar);
    }
    
    $this->db->where('id_buku', $id);
    return $this->db->delete('buku');
  }

  public function get_filtered($search=null, $stok=null, $tahun=null, $penulis=null){
    $this->db->from('buku');

    if(!empty($search)){
      $this->db->like('nama_buku', $search);
    }
    if(!empty($penulis)){
      $this->db->like('penulis', $penulis);
    }
    if(!empty($tahun)){
      $this->db->where('tahun', $tahun);
    }
    if($stok === 'ada'){
      $this->db->where('stok >', 0);
    } elseif($stok === 'habis'){
      $this->db->where('stok', 0);
    }

    return $this->db->get()->result();
  }

  public function kurangi_stok($id_buku){
    $this->db->set('stok', 'stok-1', FALSE);
    $this->db->where('id_buku', $id_buku);
    $this->db->update('buku');
  }

  public function tambah_stok($id_buku){
    $this->db->set('stok', 'stok+1', FALSE);
    $this->db->where('id_buku', $id_buku);
    $this->db->update('buku');
  }

  public function get_available(){
    $this->db->where('stok >', 0); // Hanya ambil buku yang ada stoknya
    return $this->db->get('buku')->result();
  }
}