<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct(){
        parent::__construct();

        if(!$this->session->userdata('login')){
            redirect('auth');
        }

        $this->load->model('Transaksi_model');
    }

    // ================= VIEW =================
    public function index(){

        $awal   = $this->input->get('tanggal_awal');
        $akhir  = $this->input->get('tanggal_akhir');
        $status = $this->input->get('status');

        $data['laporan'] = $this->Transaksi_model
            ->get_laporan_filter($awal, $akhir, $status);

        $this->load->view('layouts/header');
        $this->load->view('layouts/sidebar');
        $this->load->view('admin/laporan/index', $data);
        $this->load->view('layouts/footer');
    }

    // ================= PDF SESUAI FILTER =================
    public function pdf(){

        $awal   = $this->input->get('tanggal_awal');
        $akhir  = $this->input->get('tanggal_akhir');
        $status = $this->input->get('status');

        $data['laporan'] = $this->Transaksi_model
            ->get_laporan_filter($awal, $akhir, $status);

        $html = $this->load->view('admin/laporan/pdf', $data, true);

        $this->load->library('pdf');
        $this->pdf->generate($html, 'laporan-filter');
    }

    // ================= PRESET =================
    public function pdf_harian(){
        $today = date('Y-m-d');
        redirect('laporan/pdf?tanggal_awal='.$today.'&tanggal_akhir='.$today);
    }

    public function pdf_mingguan(){
        $awal = date('Y-m-d', strtotime('-7 days'));
        $akhir = date('Y-m-d');
        redirect("laporan/pdf?tanggal_awal=$awal&tanggal_akhir=$akhir");
    }

    public function pdf_bulanan(){
        $awal = date('Y-m-01');
        $akhir = date('Y-m-t');
        redirect("laporan/pdf?tanggal_awal=$awal&tanggal_akhir=$akhir");
    }

    public function pdf_tahunan(){
        $awal = date('Y-01-01');
        $akhir = date('Y-12-31');
        redirect("laporan/pdf?tanggal_awal=$awal&tanggal_akhir=$akhir");
    }
}