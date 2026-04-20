<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct(){
        parent::__construct();
        // Cek login
        if(!$this->session->userdata('login')){
            redirect(base_url('index.php/auth'));
        }
    }

    public function index(){
        $data['title'] = 'Dashboard';
        
        // Ambil data statistik
        $data['total_buku']      = $this->db->count_all('buku');
        $data['total_anggota']   = $this->db->count_all('anggota');
        $data['total_transaksi'] = $this->db->count_all('transaksi');
        $data['total_users']     = $this->db->count_all('users');

        // Ambil data transaksi per bulan untuk grafik gelombang
        $tahun = date('Y');
        $bulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $this->db->where('MONTH(tanggal_pinjam)', $i);
            $this->db->where('YEAR(tanggal_pinjam)', $tahun);
            $bulanan[] = $this->db->count_all_results('transaksi');
        }
        $data['grafik_bulanan'] = json_encode($bulanan);

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/sidebar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('layouts/footer');
    }
}