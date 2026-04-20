<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct(){
        parent::__construct();

        if(!$this->session->userdata('login')){
            redirect('auth');
        }

        if($this->session->userdata('role') != 'user'){
            show_404();
        }

        $this->load->model('Transaksi_model');
        $this->load->model('Buku_model');
    }

    // ================= DASHBOARD =================
    public function dashboard()
    {
        $id = $this->session->userdata('id_anggota');

        $this->db->where('id_anggota', $id);
        $total_pinjaman = $this->db->count_all_results('transaksi');

        $this->db->where('id_anggota', $id);
        $this->db->where('status', 'dipinjam');
        $dipinjam = $this->db->count_all_results('transaksi');

        $this->db->select_sum('denda');
        $this->db->where('id_anggota', $id);
        $denda = $this->db->get('transaksi')->row()->denda;

        $data = [
            'total_pinjaman' => $total_pinjaman,
            'dipinjam'       => $dipinjam,
            'total_denda'    => $denda ? $denda : 0
        ];

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar_user');
        $this->load->view('user/dashboard', $data);
        $this->load->view('layouts/footer');
    }

    // ================= BUKU + FILTER =================
    public function buku()
    {
        $search = $this->input->get('search');
        $stok   = $this->input->get('stok');
        $tahun  = $this->input->get('tahun');

        $data['buku'] = $this->Buku_model->get_filtered($search, $stok, $tahun);

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar_user');
        $this->load->view('user/buku', $data);
        $this->load->view('layouts/footer');
    }

    // ================= TRANSAKSI + FILTER =================
    public function transaksi()
    {
        $id = $this->session->userdata('id_anggota');

        $search = $this->input->get('search');
        $status = $this->input->get('status');

        $data['transaksi'] = $this->Transaksi_model
    ->get_by_user($id, $search, $status);

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar_user');
        $this->load->view('user/transaksi', $data);
        $this->load->view('layouts/footer');
    }

    // ================= PINJAM =================
    public function pinjam($id_buku)
    {
        $id_anggota = $this->session->userdata('id_anggota');

        $buku = $this->db->get_where('buku', ['id_buku' => $id_buku])->row();

        if(!$buku || $buku->stok <= 0){
            $this->session->set_flashdata('error','Stok buku habis');
            redirect('user/buku');
        }

        $tanggal_pinjam = date('Y-m-d');
        $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));

        $data = [
            'id_anggota'      => $id_anggota,
            'id_buku'         => $id_buku,
            'tanggal_pinjam'  => $tanggal_pinjam,
            'tanggal_kembali' => $tanggal_kembali,
            'status'          => 'dipinjam',
            'denda'           => 0
        ];

        $this->Transaksi_model->insert($data);

        $this->db->set('stok','stok-1', FALSE);
        $this->db->where('id_buku', $id_buku);
        $this->db->update('buku');

        $this->session->set_flashdata('success','Buku berhasil dipinjam');
        redirect('user/transaksi');
    }

    // ================= PROFILE =================
public function profile()
{
    $id = $this->session->userdata('id_anggota');
    $this->load->model('User_model');

    // Mengambil data lengkap (User + Anggota) lewat Model
    $data['user'] = $this->User_model->get_profile($id);

    // Ambil statistik tambahan
    $this->db->where('id_anggota', $id);
    $data['total_pinjam'] = $this->db->count_all_results('transaksi');

    $this->load->view('layouts/header');
    $this->load->view('layouts/sidebar_user');
    $this->load->view('user/profile', $data);
    $this->load->view('layouts/footer');
}

public function cetak_kartu()
{
    $id = $this->session->userdata('id_anggota');
    $this->load->model('User_model');

    $data_user = $this->User_model->get_profile($id);

    if (!$data_user) {
        show_error('Data profil tidak ditemukan.');
    }

    $data['anggota'] = $data_user;
    $data['is_pdf'] = false; // Ini kuncinya agar di view pakai base_url

    $this->load->view('admin/anggota/kartu', $data);
}
}