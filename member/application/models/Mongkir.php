<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mongkir extends CI_Model {
    private $api_key = "fab8a22cf34aa948b0e3b96b45833a93";

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
    }

    // 1. Ambil Semua Provinsi (Session 1x seumur login)
    public function tampil_provinsi() {
        $cached_provinsi = $this->session->userdata('cache_provinsi');
        if (!empty($cached_provinsi)) {
            return $cached_provinsi;
        }

        $data = $this->_request_api("https://rajaongkir.komerce.id/api/v1/destination/province");
        if (!empty($data)) {
            $this->session->set_userdata('cache_provinsi', $data);
        }
        return $data;
    }

    // 2. Ambil Kabupaten/Kota (Session terpusat, dibuka 1x per provinsi untuk berkali-kali)
    public function tampil_kota_by_provinsi($nama_provinsi) {
        // Normalisasi nama provinsi (huruf besar semua & hapus spasi berlebih) agar key selalu cocok
        $prov_key = strtoupper(trim($nama_provinsi));
        if (empty($prov_key)) {
            return [];
        }

        // Ambil seluruh bank cache kota dari session
        $semua_cache_kota = $this->session->userdata('cache_semua_kota');
        if (!is_array($semua_cache_kota)) {
            $semua_cache_kota = [];
        }

        // Cek apakah provinsi ini sudah pernah diambil sebelumnya
        if (isset($semua_cache_kota[$prov_key]) && !empty($semua_cache_kota[$prov_key])) {
            return $semua_cache_kota[$prov_key]; // Langsung kembalikan dari session tanpa panggil API!
        }

        // Jika belum ada di session, panggil API Komerce 1x saja
        $keyword = urlencode($prov_key);
        $url = "https://rajaongkir.komerce.id/api/v1/destination/domestic-destination?search={$keyword}&limit=500&offset=0";
        
        $raw_data = $this->_request_api($url);
        
        $hasil_kabupaten = [];
        $list_kota_unik = [];

        if (!empty($raw_data)) {
            foreach ($raw_data as $item) {
                $city = $item['city_name'] ?? '';
                if (!empty($city) && !in_array($city, $list_kota_unik)) {
                    $list_kota_unik[] = $city;
                    $hasil_kabupaten[] = [
                        'id'   => $item['id'],
                        'name' => $city
                    ];
                }
            }
        }

        // Simpan ke dalam array session 'cache_semua_kota' berdasarkan nama provinsi
        if (!empty($hasil_kabupaten)) {
            $semua_cache_kota[$prov_key] = $hasil_kabupaten;
            $this->session->set_userdata('cache_semua_kota', $semua_cache_kota);
        }
        
        return $hasil_kabupaten;
    }

    // 3. Helper cURL
    private function _request_api($url) {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER => array(
                "key: " . $this->api_key
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return [];
        }

        $responsi = json_decode($response, TRUE);
        return (isset($responsi["data"]) && is_array($responsi["data"])) ? $responsi["data"] : [];
    }
      
       public function biaya($origin, $destination, $weight) {
    // Pastikan berat minimal 1 gram (default 1000g jika 0)
    $weight = ($weight > 0) ? $weight : 1000;

    // Cache ongkir di session agar saat validasi form gagal / reload tidak nembak API lagi
    $cache_key = "ongkir_{$origin}_{$destination}_{$weight}";
    $cached_ongkir = $this->session->userdata($cache_key);
    if (!empty($cached_ongkir)) {
        return $cached_ongkir;
    }

    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_POSTFIELDS => http_build_query([
            'origin'      => $origin,
            'destination' => $destination,
            'weight'      => $weight,
            'courier'     => 'jne' // Bisa ditambah 'jne:jnt:sicepat' jika ingin banyak kurir
        ]),
        CURLOPT_HTTPHEADER => array(
            "Content-Type: application/x-www-form-urlencoded",
            "key: " . $this->api_key
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        log_message('error', 'cURL Ongkir Error: ' . $err);
        return [];
    }

    $result = json_decode($response, TRUE);

    // Format respons Komerce V2 menggunakan key 'data'
    if (isset($result['data']) && is_array($result['data']) && !empty($result['data'])) {
        $costs = [];
        foreach ($result['data'] as $item) {
            $costs[] = [
                'service'     => $item['service'] ?? '',
                'description' => $item['description'] ?? '',
                'cost'        => [
                    [
                        'value' => $item['cost'] ?? 0,
                        'etd'   => $item['etd'] ?? '-'
                    ]
                ]
            ];
        }

        $formatted_result = [
            'code'  => $result['data'][0]['code'] ?? 'jne',
            'name'  => $result['data'][0]['name'] ?? 'Jalur Nugraha Ekakurir (JNE)',
            'costs' => $costs
        ];

        $this->session->set_userdata($cache_key, $formatted_result);
        return $formatted_result;
    }

    return [];
}
}