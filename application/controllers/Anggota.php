<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota extends CI_Controller {

  public function __construct() {
    parent::__construct();

    // 1. CEK LOGIN (Si Satpam)
    if (!$this->session->userdata('login')) {
        $this->session->set_flashdata('error', 'Silakan login terlebih dahulu');
        redirect('auth');
    }

    // 2. LOAD MODEL (Si Pelayan Data)
    // Jangan dihapus, tetap muat model yang dibutuhkan controller ini
    $this->load->model('Anggota_model'); 
    
    // Kamu juga bisa load helper/library tambahan di sini jika perlu
    $this->load->helper('form'); 
}

  // =======================
  // INDEX + SEARCH
  // =======================
  public function index(){

    $search = $this->input->get('search');

    if($search){
      $data['anggota'] = $this->Anggota_model->search($search);
    } else {
      $data['anggota'] = $this->Anggota_model->get_all();
    }

    $data['title'] = 'Data Anggota';

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/sidebar');
    $this->load->view('admin/anggota/index', $data);
    $this->load->view('layouts/footer');
  }

  // =======================
  // TAMBAH
  // =======================
  public function tambah(){
    $data['title'] = 'Tambah Anggota';

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/sidebar');
    $this->load->view('admin/anggota/tambah');
    $this->load->view('layouts/footer');
  }

  // =======================
  // SIMPAN
  // =======================
  public function simpan(){

    $username = $this->input->post('username');
    $password = $this->input->post('password');

    // VALIDASI USERNAME
    $cek = $this->db->get_where('users', ['username' => $username])->row();
    if($cek){
      $this->session->set_flashdata('error','Username sudah dipakai');
      redirect('anggota/tambah');
    }

    // SIMPAN ANGGOTA
    $data_anggota = [
      'nis'          => $this->input->post('nis'),
      'nama_anggota' => $this->input->post('nama_anggota'),
      'kelas'        => $this->input->post('kelas'),
      'jurusan'      => $this->input->post('jurusan'),
      'no_telp'      => $this->input->post('no_telp'),
    ];

    $this->db->insert('anggota', $data_anggota);
    $id_anggota = $this->db->insert_id();

    // SIMPAN USER LOGIN
    $data_user = [
      'id_anggota' => $id_anggota,
      'username'   => $username,
      'password'   => password_hash($password, PASSWORD_DEFAULT),
      'role'       => 'user'
    ];

    $this->db->insert('users', $data_user);

    redirect('anggota');
  }

  // =======================
  // EDIT
  // =======================
  public function edit($id){
    $data['anggota'] = $this->Anggota_model->get_by_id($id);
    $data['title'] = 'Edit Anggota';

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/sidebar');
    $this->load->view('admin/anggota/edit', $data);
    $this->load->view('layouts/footer');
  }

  // =======================
  // UPDATE
  // =======================
  public function update($id){

    $data = [
      'nis'          => $this->input->post('nis'),
      'nama_anggota' => $this->input->post('nama_anggota'),
      'kelas'        => $this->input->post('kelas'),
      'jurusan'      => $this->input->post('jurusan'),
      'no_telp'      => $this->input->post('no_telp'),
    ];

    $this->Anggota_model->update($id, $data);

    redirect('anggota');
  }

  // =======================
  // HAPUS
  // =======================
  public function hapus($id){
    $this->Anggota_model->delete($id);
    redirect('anggota');
  }

public function kartu($id){
    $anggota = $this->Anggota_model->get_by_id($id);

    if(!$anggota){
        show_404();
    }

    $data['anggota'] = $anggota;
    $data['is_pdf'] = true; // <--- WAJIB TAMBAHIN INI BIAR LOGO MUNCUL DI PDF

    // load pdf
    $this->load->library('pdf');

    // Pastikan variabel $data ikut dikirim ke view
    $html = $this->load->view('admin/anggota/kartu', $data, true);

    $this->pdf->loadHtml($html);
    $this->pdf->setPaper('A4', 'portrait');
    $this->pdf->render();

    $this->pdf->stream("kartu_anggota.pdf", ["Attachment" => false]);
}

}