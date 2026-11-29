<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mpengguna');
        $this->load->library(['session', 'form_validation']);
    }

    public function index() {
        $this->load->view('header');
        $this->load->view('login');
        $this->load->view('footer');
    }

    public function proses_login() {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email', [
            'required' => 'Kolom %s wajib diisi.',
            'valid_email' => 'Kolom %s harus berisi email yang valid.'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required', [
            'required' => 'Kolom %s wajib diisi.'
        ]);
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header');
            $this->load->view('login');
            $this->load->view('templates/footer');
        } else {
            $email = $this->input->post('email');
            $password = sha1($this->input->post('password')); // Sesuaikan hashing jika menggunakan metode lain
    
            // Cek di tabel pengguna
            $pengguna = $this->Mpengguna->get_user_by_email($email);
    
            if ($pengguna && $password === $pengguna->password) {
                // Set session untuk pengguna
                $is_profil_lengkap = !empty($pengguna->no_ktp) && !empty($pengguna->alamat) && !empty($pengguna->kode_kab_kota);
                $this->session->set_userdata([
                    'id_pengguna' => $pengguna->id_pengguna,
                    'nama_pengguna' => $pengguna->nama_pengguna,
                    'email_pengguna' => $pengguna->email_pengguna,
                    'logged_in' => TRUE,
                    'profil_lengkap' => $is_profil_lengkap,
                    'role' => 'pengguna' // Menandai role sebagai pengguna
                ]);
                $this->session->set_flashdata('pesan_sukses', 'Selamat Datang di Griya Wastra!');
                redirect('welcome');
                return;
            }
    
            // Cek di tabel admin
            $admin = $this->Mpengguna->get_admin_by_email($email);
    
            if ($admin && $password === $admin->password_admin) { // Perbaiki kolom menjadi password_admin
                // Set session untuk admin
                $this->session->set_userdata([
                    'id_admin' => $admin->id_admin,
                    'nama_admin' => $admin->nama_admin,
                    'email_admin' => $admin->email_admin, // Sesuaikan nama kolom dengan tabel
                    'logged_in' => TRUE,
                    'role' => 'admin' // Menandai role sebagai admin
                ]);
                $this->session->set_flashdata('pesan_sukses', 'Selamat Datang Admin!');
                redirect('http://localhost/griyawastra/admin/');
                return;
            }
    
            // Jika email atau password salah
            $this->session->set_flashdata('pesan_gagal', 'Email atau Password salah.');
            redirect('login');
        }
    }
    

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}
