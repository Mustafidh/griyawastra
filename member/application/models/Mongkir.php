<?php
class Mongkir extends CI_Model {
   
    // Pastikan menggunakan API Key baru dari Komerce
    private $api_key = "fab8a22cf34aa948b0e3b96b45833a93";

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
    }

    public function tampil_provinsi() {
        // 1. Cek apakah data provinsi sudah ada di session
        $cached_provinsi = $this->session->userdata('cache_provinsi');
        if (!empty($cached_provinsi)) {
            return $cached_provinsi; // Langsung kembalikan tanpa panggil API
        }

        // 2. Jika belum ada di session, baru panggil API Komerce (1x saja)
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/destination/province",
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
            echo "cURL Error #:" . $err;
            return [];
        } else {
            $responsi = json_decode($response, TRUE);
            if (isset($responsi["data"]) && is_array($responsi["data"])) {
                // 3. Simpan hasil ke session agar bisa dipakai berkali-kali selama login
                $this->session->set_userdata('cache_provinsi', $responsi["data"]);
                return $responsi["data"];
            } else {
                echo "<pre>API Error: "; print_r($responsi); echo "</pre>";
                return [];
            }
        }
    }

      
        public function biaya($origin, $destination, $weight) {
          $curl = curl_init();
      
          curl_setopt_array($curl, array(
              CURLOPT_URL => "https://api.rajaongkir.com/starter/cost",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 30,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "POST",
              CURLOPT_POSTFIELDS => http_build_query([
                  'origin' => $origin,
                  'destination' => $destination,
                  'weight' => $weight,
                  'courier' => 'jne'
              ]),
              CURLOPT_HTTPHEADER => array(
                  "Content-Type: application/x-www-form-urlencoded",
                  "key: fab8a22cf34aa948b0e3b96b45833a93"
              ),
          ));
      
          $response = curl_exec($curl);
          $err = curl_error($curl);
      
          curl_close($curl);
      
          if ($err) {
              echo "cURL Error #:" . $err;
              return array(); 
          } else {
              $response = json_decode($response, TRUE);
    
              if (isset($response['rajaongkir']['status']['code']) && $response['rajaongkir']['status']['code'] == 200) {
                  if (!empty($response['rajaongkir']['results'][0])) {
                      return $response['rajaongkir']['results'][0];
                  } else {
                      echo "Data pengiriman tidak ditemukan.";
                      return array();
                  }
              } else {
                  echo "Error dari API: " . $response['rajaongkir']['status']['description'];
                  return array();
              }
          }
      }
      
  }