<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct(){
        parent::__construct();
        // Load library & helper secara global di constructor
        $this->load->library(['session', 'form_validation']);
        $this->load->database();
        $this->load->helper('url');
    }

    // ================= LOGIN VIEW =================
    public function index(){
        // Jika sudah login, jangan boleh ke halaman login lagi
        if($this->session->userdata('login')){
            $this->_redirect_by_role($this->session->userdata('role'));
        }
        $this->load->view('auth/login');
    }

    // ================= PROSES LOGIN =================
    public function proses_login()
    {
        $username = trim($this->input->post('username'));
        $password = $this->input->post('password');

        if(empty($username) || empty($password)){
            $this->session->set_flashdata('error','Username dan password wajib diisi');
            redirect('auth');
        }

        // Ambil data user beserta data anggotanya
        $this->db->select('users.*, anggota.nama_anggota, anggota.nis');
        $this->db->from('users');
        $this->db->join('anggota','anggota.id_anggota = users.id_anggota','left');
        $this->db->where('users.username', $username);
        $user = $this->db->get()->row();

        // Verifikasi User & Password
        if($user && password_verify($password, $user->password)){
            
            // Keamanan: Regenerate session ID setelah login berhasil
            $this->session->sess_regenerate();

            $role = $user->role ? $user->role : 'user';

            $this->session->set_userdata([
                'login'      => true,
                'id_user'    => $user->id_user,
                'id_anggota' => $user->id_anggota,
                'username'   => $user->username,
                'nama'       => $user->nama_anggota,
                'nis'        => $user->nis,
                'role'       => $role
            ]);

            $this->_redirect_by_role($role);
        } else {
            $this->session->set_flashdata('error','Username atau Password salah');
            redirect('auth');
        }
    }

    // Helper function untuk redirect (Biar gak nulis berulang)
    private function _redirect_by_role($role){
        if($role == 'admin'){
            redirect('dashboard');
        } else {
            redirect('user/dashboard');
        }
    }

    // ================= REGISTER VIEW =================
    public function register(){
        $this->load->view('auth/register');
    }

    // ================= PROSES REGISTER =================
    public function proses_register()
    {
        // Gunakan Form Validation CI3 agar lebih aman
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('auth/register');
        }

        // Ambil data input
        $data_anggota = [
            'nis'          => trim($this->input->post('nis')),
            'nama_anggota' => trim($this->input->post('nama')),
            'kelas'        => trim($this->input->post('kelas')),
            'jurusan'      => trim($this->input->post('jurusan')),
            'no_telp'      => trim($this->input->post('no_telp'))
        ];

        // Mula Transaksi Database
        $this->db->trans_start();

            // 1. Insert ke tabel anggota
            $this->db->insert('anggota', $data_anggota);
            $id_anggota = $this->db->insert_id();

            // 2. Insert ke tabel users
            $data_user = [
                'id_anggota' => $id_anggota,
                'username'   => trim($this->input->post('username')),
                'password'   => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role'       => 'user'
            ];
            $this->db->insert('users', $data_user);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            // Jika transaksi gagal, kirim error
            $this->session->set_flashdata('error', 'Pendaftaran gagal, silakan coba lagi.');
            redirect('auth/register');
        } else {
            $this->session->set_flashdata('success', 'Akun berhasil dibuat, silakan login.');
            redirect('auth');
        }
    }

    // ================= LOGOUT =================
    public function logout(){
    $this->session->sess_destroy();
    redirect('katalog'); 
}
}