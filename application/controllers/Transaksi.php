<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function __construct(){
        parent::__construct();

        if(!$this->session->userdata('login')){
            redirect('auth');
        }

        $this->load->model('Transaksi_model');
        $this->load->model('Buku_model');
        $this->load->model('Anggota_model');
    }

    // =======================
    // INDEX + FILTER
    // =======================
    public function index(){

        $search = $this->input->get('search');
        $status = $this->input->get('status');

        $data['transaksi'] = $this->Transaksi_model->get_filtered($search, $status);

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar');
        $this->load->view('admin/transaksi/index', $data);
        $this->load->view('layouts/footer');
    }

    // =======================
    // FORM PINJAM
    // =======================
    public function pinjam(){

        $data['anggota'] = $this->Anggota_model->get_all();
        $data['buku']    = $this->Buku_model->get_available();

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar');
        $this->load->view('admin/transaksi/pinjam', $data);
        $this->load->view('layouts/footer');
    }

    // =======================
    // SIMPAN
    // =======================
    public function simpan(){

        $tanggal_pinjam = $this->input->post('tanggal_pinjam');

        $tanggal_kembali = date(
            'Y-m-d',
            strtotime($tanggal_pinjam . ' +7 days')
        );

        $data = [
            'id_anggota'      => $this->input->post('id_anggota'),
            'id_buku'         => $this->input->post('id_buku'),
            'tanggal_pinjam'  => $tanggal_pinjam,
            'tanggal_kembali' => $tanggal_kembali,
            'status'          => 'dipinjam',
            'denda'           => 0
        ];

        $this->Transaksi_model->insert($data);

        // kurangi stok
        $this->Buku_model->kurangi_stok($data['id_buku']);

        redirect('transaksi');
    }

    // =======================
    // KEMBALI
    // =======================
    public function kembali($id){

        $transaksi = $this->Transaksi_model->get_by_id($id);

        if(!$transaksi){
            show_404();
        }

        if($transaksi->status == 'dikembalikan'){
            redirect('transaksi');
        }

        $today = date('Y-m-d');
        $denda = 0;

        if($today > $transaksi->tanggal_kembali){
            $selisih = floor(
                (strtotime($today) - strtotime($transaksi->tanggal_kembali)) / 86400
            );
            $denda = $selisih * 10000;
        }

        $this->Transaksi_model->update($id, [
            'status' => 'dikembalikan',
            'denda'  => $denda
        ]);

        // tambah stok
        $this->Buku_model->tambah_stok($transaksi->id_buku);

        redirect('transaksi');
    }

    // =======================
    // HAPUS
    // =======================
    public function hapus($id){

        $transaksi = $this->Transaksi_model->get_by_id($id);

        if(!$transaksi){
            show_404();
        }

        if($transaksi->status == 'dipinjam'){
            $this->Buku_model->tambah_stok($transaksi->id_buku);
        }

        $this->Transaksi_model->delete($id);

        redirect('transaksi');
    }


//detail
    public function detail($id){

    $data['transaksi'] = $this->db
        ->select('transaksi.*, anggota.nama_anggota, anggota.kelas, anggota.jurusan, buku.nama_buku, buku.penulis, buku.penerbit, buku.tahun')
        ->from('transaksi')
        ->join('anggota','anggota.id_anggota=transaksi.id_anggota')
        ->join('buku','buku.id_buku=transaksi.id_buku')
        ->where('transaksi.id_transaksi', $id)
        ->get()
        ->row();

    if(!$data['transaksi']){
        show_404();
    }

    $this->load->view('layouts/header');
    $this->load->view('layouts/sidebar');
    $this->load->view('admin/transaksi/detail', $data);
    $this->load->view('layouts/footer');
}
}