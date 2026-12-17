<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Mpengguna', 'Mongkir']);
        $this->load->library(['session', 'form_validation']);
    }

    public function index() {
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $email_pengguna = $this->session->userdata('email_pengguna');
        $pengguna = $this->Mpengguna->get_pengguna_by_email($email_pengguna);

        $data['username']          = $pengguna->nama_pengguna ?? '';
        $data['email']             = $pengguna->email_pengguna ?? '';
        $data['alamat']            = $pengguna->alamat ?? '';
        $data['ktp']               = $pengguna->no_ktp ?? '';
        $data['phone']             = $pengguna->no_hp ?? '';
        $data['password']          = '';
        
        // Data Provinsi & Kabupaten yang tersimpan di DB
        $data['kode_provinsi']     = $pengguna->kode_provinsi ?? '';
        $data['nama_provinsi']     = $pengguna->nama_provinsi ?? '';
        $data['kode_kab_kota']     = $pengguna->kode_kab_kota ?? '';
        $data['nama_kab_pengguna'] = $pengguna->nama_kab_pengguna ?? '';

        // Load data provinsi untuk dropdown pertama
        $data['provinsi'] = $this->Mongkir->tampil_provinsi(); 

        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Nama Pengguna', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('address', 'Alamat', 'required');
            $this->form_validation->set_rules('phone', 'No. Telepon', 'required');
            $this->form_validation->set_rules('ktp', 'No. KTP', 'required|numeric|min_length[16]|max_length[16]');
            $this->form_validation->set_rules('province', 'Provinsi', 'required');
            $this->form_validation->set_rules('city', 'Kabupaten/Kota', 'required');

            if (!empty($this->input->post('password'))) {
                $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            }

            if ($this->form_validation->run() == TRUE) {
                $kode_prov = $this->input->post('province');
                $nama_prov = $this->input->post('nama_prov_hidden');
                $kode_kab  = $this->input->post('city');
                $nama_kab  = $this->input->post('nama_kab_hidden'); 
                
                $password = !empty($this->input->post('password')) ? sha1($this->input->post('password')) : $pengguna->password;

                $updated_data = [
                    'nama_pengguna'     => $this->input->post('username'),
                    'email_pengguna'    => $this->input->post('email'),
                    'alamat'            => $this->input->post('address'),
                    'no_hp'             => $this->input->post('phone'),
                    'no_ktp'            => $this->input->post('ktp'),
                    'kode_provinsi'     => $kode_prov, // Simpan kode provinsi
                    'nama_provinsi'     => $nama_prov, // Simpan nama provinsi
                    'kode_kab_kota'     => $kode_kab,  // Simpan kode kabupaten
                    'nama_kab_pengguna' => $nama_kab,  // Simpan nama kabupaten
                    'password'          => $password
                ];

                $this->Mpengguna->update_pengguna($email_pengguna, $updated_data);

                $is_profil_lengkap = !empty($updated_data['no_ktp']) && !empty($updated_data['alamat']) && !empty($updated_data['kode_kab_kota']);
                $this->session->set_userdata('profil_lengkap', $is_profil_lengkap);

                $this->session->set_flashdata('pesan_sukses', 'Data berhasil diperbarui.');
                redirect('welcome');
            }
        }

        $this->load->view('header');
        $this->load->view('profil', $data);
        $this->load->view('footer');
    }

    // WAJIB ADA: Method untuk AJAX mengambil Kabupaten/Kota
    public function get_kota() {
        $nama_provinsi = $this->input->get('nama_provinsi');
        $kota = $this->Mongkir->tampil_kota_by_provinsi($nama_provinsi);
        
        header('Content-Type: application/json');
        echo json_encode($kota);
    }
}


