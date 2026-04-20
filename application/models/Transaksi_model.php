<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {

    // =============================
    // 🔥 CORE QUERY (PRIVATE)
    // Digunakan agar tidak menulis JOIN berulang-ulang
    // =============================
    private function base_query(){
        $this->db
            ->select('transaksi.*, anggota.nama_anggota, buku.nama_buku')
            ->from('transaksi')
            ->join('anggota', 'anggota.id_anggota = transaksi.id_anggota')
            ->join('buku', 'buku.id_buku = transaksi.id_buku');
    }

    // =============================
    // 🔥 FILTER GLOBAL (ADMIN)
    // =============================
    public function get_filtered($search = null, $status = null){
        $this->base_query();

        if(!empty($search)){
            $this->db->group_start()
                ->like('anggota.nama_anggota', $search)
                ->or_like('buku.nama_buku', $search)
            ->group_end();
        }

        $this->apply_status_filter($status);

        $this->db->order_by('id_transaksi', 'DESC');
        $data = $this->db->get()->result();

        return $this->set_status_label($data);
    }

    // =============================
    // 🔥 FILTER USER
    // =============================
    public function get_by_user($id_anggota, $search = null, $status = null){
        $this->base_query();
        $this->db->where('transaksi.id_anggota', $id_anggota);

        if(!empty($search)){
            $this->db->group_start()
                ->like('buku.nama_buku', $search)
                ->or_like('anggota.nama_anggota', $search)
            ->group_end();
        }

        $this->apply_status_filter($status);

        $this->db->order_by('id_transaksi', 'DESC');
        $data = $this->db->get()->result();

        return $this->set_status_label($data);
    }

    // =============================
    // 🔥 LAPORAN (VERSI RINGKAS)
    // =============================
    public function get_laporan_filter($awal = null, $akhir = null, $status = null){
        $this->base_query();

        if($awal)  $this->db->where('transaksi.tanggal_pinjam >=', $awal);
        if($akhir) $this->db->where('transaksi.tanggal_pinjam <=', $akhir);
        
        $this->apply_status_filter($status);

        $this->db->order_by('id_transaksi', 'DESC');
        $data = $this->db->get()->result();

        return $this->set_status_label($data);
    }

    // =============================
    // 🔥 PRIVATE HELPERS
    // =============================

    // Helper untuk menangani logika status yang berulang
    private function apply_status_filter($status){
        if($status == 'dipinjam'){
            $this->db->where('transaksi.status', 'dipinjam');
        } elseif($status == 'dikembalikan'){
            $this->db->where('transaksi.status', 'dikembalikan');
        } elseif($status == 'telat'){
            $this->db->where('transaksi.status', 'dipinjam');
            $this->db->where('transaksi.tanggal_kembali <', date('Y-m-d'));
        }
    }

    // Helper untuk menghitung denda otomatis secara real-time
    private function set_status_label($data){
        $today = date('Y-m-d');
        foreach($data as $row){
            if($row->status == 'dipinjam' && $today > $row->tanggal_kembali){
                $selisih = floor((strtotime($today) - strtotime($row->tanggal_kembali)) / 86400);
                $row->status_label = 'telat';
                $row->denda = $selisih * 1000; // Misal denda 1000/hari
            } else {
                $row->status_label = $row->status;
            }
        }
        return $data;
    }

    // =============================
    // 🔥 CRUD BASIC
    // =============================
    public function insert($data){
        return $this->db->insert('transaksi', $data);
    }

    public function get_by_id($id){
        return $this->db->get_where('transaksi', ['id_transaksi' => $id])->row();
    }

    public function update($id, $data){
        return $this->db->where('id_transaksi', $id)->update('transaksi', $data);
    }

    public function delete($id){
        return $this->db->where('id_transaksi', $id)->delete('transaksi');
    }
}