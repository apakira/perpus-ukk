<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog extends CI_Controller { // Nama class harus Katalog

    public function __construct(){
        parent::__construct();
        $this->load->model('Buku_model');
    }

public function index(){
    // 1. Tangkap inputan dari view (Katalog_buku.php)
    $search = $this->input->get('search');
    $stok   = $this->input->get('stok');
    $tahun  = $this->input->get('tahun');

    $data['title'] = 'Katalog Perpustakaan';
    
    // 2. GANTI INI! Panggil get_filtered, jangan get_all
    $data['buku']  = $this->Buku_model->get_filtered($search, $stok, $tahun);

    // 3. Load View
    $this->load->view('layouts/header_public', $data);
    $this->load->view('katalog_buku', $data); 
    $this->load->view('layouts/footer');
}
}