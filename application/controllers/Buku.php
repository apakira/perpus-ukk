<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku extends CI_Controller {

  public function __construct(){
    parent::__construct();
    // Proteksi login
    if(!$this->session->userdata('login')){
      redirect(base_url('index.php/auth'));
    }
    $this->load->model('Buku_model');
    $this->load->helper(array('form', 'url', 'file')); 
  }

  public function index(){
    $data['title'] = 'Data Buku';
    
    // Ambil parameter filter
    $search  = $this->input->get('search');
    $stok    = $this->input->get('stok');
    $tahun   = $this->input->get('tahun');
    $penulis = $this->input->get('penulis');

    $data['buku'] = $this->Buku_model->get_filtered($search, $stok, $tahun, $penulis);

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/sidebar');
    $this->load->view('admin/buku/index', $data);
    $this->load->view('layouts/footer');
  }

  public function tambah() {
    // 1. Cek apakah ada data yang dikirim (POST)
    if ($this->input->post()) {
        
        // 2. Konfigurasi Upload
        $config['upload_path']   = './assets/uploads/bukubuku/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 2048;
        $config['file_name']     = 'book-' . time();

        $this->load->library('upload', $config);

        // 3. Proses Upload
        if ($this->upload->do_upload('gambar')) {
            $gambar = $this->upload->data('file_name');
        } else {
            // Jika gagal upload, kita pakai gambar default
            $gambar = 'default.jpg';
        }

        // 4. Siapkan Data (Pastikan semua kolom di tabel ada di sini)
        $data = [
            'nama_buku' => $this->input->post('nama_buku'),
            'penulis'   => $this->input->post('penulis'),
            'penerbit'  => $this->input->post('penerbit'), // Cek apakah di View sudah ada input ini!
            'tahun'     => $this->input->post('tahun'),
            'stok'      => $this->input->post('stok'),
            'gambar'    => $gambar
        ];

        // 5. Eksekusi Simpan
        $simpan = $this->Buku_model->insert($data);

        // 6. Redirect
        redirect(base_url('index.php/buku'));
        return; // Menghentikan eksekusi agar tidak lari ke bawah
    }

    // Jika tidak ada POST (hanya buka halaman), tampilkan View
    $data['title'] = 'Tambah Buku Baru';
    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/sidebar');
    $this->load->view('admin/buku/tambah', $data);
    $this->load->view('layouts/footer');
}

  public function edit($id){
    $buku_lama = $this->Buku_model->get_by_id($id);

    if($this->input->post()){
      $config['upload_path']   = './assets/uploads/bukubuku/';
      $config['allowed_types'] = 'gif|jpg|png|jpeg';
      $config['max_size']      = 2048;
      $config['file_name']     = 'book-' . time();

      $this->load->library('upload', $config);

      $data = [
        'nama_buku' => $this->input->post('nama_buku'),
        'penulis'   => $this->input->post('penulis'),
        'penerbit'  => $this->input->post('penerbit'),
        'tahun'     => $this->input->post('tahun'),
        'stok'      => $this->input->post('stok'),
      ];

      // Jika user mengunggah foto baru
      if ($this->upload->do_upload('gambar')) {
        $gambar_baru = $this->upload->data('file_name');
        $data['gambar'] = $gambar_baru;

        // Hapus foto lama dari folder (supaya tidak menumpuk)
        if ($buku_lama->gambar != 'default.jpg') {
          @unlink('./assets/uploads/bukubuku/' . $buku_lama->gambar);
        }
      }

      $this->Buku_model->update($id, $data);
      redirect(base_url('index.php/buku'));
    }

    $data['title'] = 'Edit Buku';
    $data['buku']  = $buku_lama;
    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/sidebar');
    $this->load->view('admin/buku/edit', $data);
    $this->load->view('layouts/footer');
  }

  public function hapus($id){
    $buku = $this->Buku_model->get_by_id($id);

    // Hapus file fisik jika bukan default.jpg
    if ($buku->gambar != 'default.jpg') {
      @unlink('./assets/uploads/bukubuku/' . $buku->gambar);
    }

    $this->Buku_model->delete($id);
    redirect(base_url('index.php/buku'));
  }
}