<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengembalian extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mpengembalian');
    }

    public function simpan()
    {
        // Validasi input
        $this->form_validation->set_rules('id_penyewaan', 'ID Penyewaan', 'required|integer');
        $this->form_validation->set_rules('hari_terlewat', 'Hari Terlewat', 'required');
        $this->form_validation->set_rules('nama_ekspedisi', 'Nama Ekspedisi', 'required');
        $this->form_validation->set_rules('biaya_ekspedisi', 'Biaya Ekspedisi', 'required|integer');
        $this->form_validation->set_rules('total_pengembalian', 'Total Pengembalian', 'required|integer');

        if (empty($_FILES['gambar_kondisi']['name'])) {
            $this->form_validation->set_rules('gambar_kondisi', 'Gambar Kondisi', 'required');
        }

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal
            $response = [
                'status' => false,
                'message' => validation_errors()
            ];
        } else {
            // Upload file gambar
            $config['upload_path'] = $this->config->item("assets_kondisi");
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['file_name'] = uniqid();

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('gambar_kondisi')) {
                $response = [
                    'status' => false,
                    'message' => $this->upload->display_errors()
                ];
            } else {
                // Data yang akan disimpan
                $upload_data = $this->upload->data();
                $kode_pengembalian = 'KPG-' . strtoupper(uniqid());
                $data = [
                    'id_penyewaan' => $this->input->post('id_penyewaan'),
                    'kode_pengembalian' =>  $kode_pengembalian,
                    'hari_terlewat' => $this->input->post('hari_terlewat'),
                    'gambar_kondisi' => $upload_data['file_name'],
                    'nama_ekspedisi' => $this->input->post('nama_ekspedisi'),
                    'biaya_ekspedisi' => $this->input->post('biaya_ekspedisi'),
                    'total_pengembalian' => $this->input->post('total_pengembalian'),
                ];

                // Simpan ke database
                if ($this->Mpengembalian->insert_pengembalian($data)) {
                    $response = [
                        'status' => true,
                    ];
                    
                    // Hanya panggil update jika penyimpanan berhasil
                    if ($this->Mpengembalian->update_status_penyewaan($data['id_penyewaan'])) {
                        $response['update_status'] = true;
                    } else {
                        $response['update_status'] = false;
                    }
                    // Jika berhasil, tampilkan SweetAlert dan redirect
                    $this->session->set_flashdata('pesan_sukses', 'Pengembalian sedang dalam verifikasi!');
                    redirect('penyewaan/daftar_sewa', 'refresh');
                } else {
                    $response = [
                        'status' => false,
                        'message' => 'Gagal menyimpan data pengembalian.'
                    ];
                }
            }
        }

        // Tampilkan respon dalam format JSON
        echo json_encode($response);
        
    }


    public function verifikasi($id_penyewaan = null) {
    // 1. Cegah ArgumentCountError jika URL diakses tanpa ID
    if (empty($id_penyewaan)) {
        $this->session->set_flashdata('pesan_error', 'ID penyewaan tidak valid.');
        redirect('penyewaan'); // Sesuaikan ke halaman daftar riwayat penyewaan Anda
        return;
    }

    $this->load->model(['Mpengembalian', 'Mpenyewaan', 'Mpengguna']);
    
    $id_pengguna = $this->session->userdata('id_pengguna');
    if (empty($id_pengguna)) {
        redirect('login');
        return;
    }

    $data['pengguna']     = $this->Mpengguna->get_detail($id_pengguna);
    $data['penyewaan']    = $this->Mpenyewaan->get_penyewaan_by_id($id_penyewaan);
    $data['pengembalian'] = $this->Mpengembalian->get_pengembalian_by_id($id_penyewaan);
    $data['produk']       = $this->Mpenyewaan->get_produk_by_penyewaan($id_penyewaan);

    if (empty($data['penyewaan'])) {
        show_404();
    }

    $data["snapToken"]   = "";
    $data["cekmidtrans"] = array();

    if ($data['penyewaan']['status_penyewaan'] == "Diverifikasi") {
        include 'midtrans-php/Midtrans.php';
        $serverKey = 'SB-Mid-server-YKNfUyKsbUesxPMo__9G1jgR';

        \Midtrans\Config::$serverKey    = $serverKey;
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        // Gunakan prefix 'KBL-' agar order_id unik dan tidak bentrok dengan order_id penyewaan awal
        $orderId     = 'KBL-' . $data['penyewaan']['id_penyewaan'];
        $grossAmount = (int) round($data['pengembalian']['total_final_pengembalian'] ?? 0);

        // 2. CEK STATUS KE MIDTRANS TERLEBIH DAHULU
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL            => "https://api.sandbox.midtrans.com/v2/" . $orderId . "/status",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => "",
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => "GET",
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER     => array(
                "accept: application/json",
                "authorization: Basic " . base64_encode($serverKey . ':') // Tanpa enter & tanpa password
            ),
        ));
        
        $response = curl_exec($curl);
        $err      = curl_error($curl);
        curl_close($curl);

        $sudahBayar = false;

        if (!$err) {
            $responsi = json_decode($response, TRUE);
            if (isset($responsi['status_code']) && in_array($responsi["status_code"], ["200", "201", 200, 201])) {
                $data["cekmidtrans"] = $responsi;
                $trxStatus = $responsi['transaction_status'] ?? '';

                if ($trxStatus == "settlement" || ($trxStatus == "capture" && ($responsi['fraud_status'] ?? '') == "accept")) {
                    $sudahBayar = true;
                    $this->Mpengembalian->set_selesai($id_penyewaan);
                    redirect('penyewaan/tampil_ulasan/' . $id_penyewaan, 'refresh');
                    return;
                }
            }
        }

        // 3. GENERATE SNAP TOKEN JIKA BELUM LUNAS & ADA TAGIHAN > 0
        if (!$sudahBayar && $grossAmount > 0) {
            $params = [
                'transaction_details' => [
                    'order_id'     => $orderId,
                    'gross_amount' => $grossAmount,
                ]
            ];
            
            try {
                $snapToken = \Midtrans\Snap::getSnapToken($params);
            } catch (Exception $e) {
                log_message('error', 'Midtrans Pengembalian Error: ' . $e->getMessage());
            }
            $data["snapToken"] = $snapToken;
        }
    }

    $this->load->view("header");
    $this->load->view("verifikasi", $data);
    $this->load->view("footer");
}

}
