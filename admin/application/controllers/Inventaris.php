<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventaris extends CI_Controller {
    
    public function index()
    {
        $this->load->model("Mproduk");
        $this->load->library('pagination');
    
        // Ambil query pencarian dari URL
        $query = $this->input->get('query');  // Mendapatkan query pencarian dari input
        if ($query) {
            // Jika ada query, menggunakan LIKE untuk pencarian nama produk
            $this->db->like('nama_produk', $query);
        }
    
        // Pagination configuration
        $config['base_url'] = base_url('inventaris/index');
        
        // Jika ada query pencarian, hitung total baris yang sesuai dengan query pencarian
        if ($query) {
            // Hitung total produk setelah filter pencarian
            $config['total_rows'] = $this->db->count_all_results('produk');
        } else {
            // Jika tidak ada pencarian, hitung total baris produk
            $config['total_rows'] = $this->Mproduk->get_total_produk();
        }
        
        $config['per_page'] = 5;  // Jumlah data per halaman
        $config['uri_segment'] = 3;  // Posisi segmen untuk nomor halaman
    
        // Custom Styling Pagination
        $config['full_tag_open'] = '<nav class="app-pagination"><ul class="pagination justify-content-center" style="gap: 5px;">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" style="color: #ffffff; background-color: #187444; border: 1px solid #187444; padding: 8px 16px; border-radius: 50px;">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = array(
            'class' => 'page-link',
            'style' => 'color: #187444; background-color: #ffffff; border: 1px solid #ddd; padding: 8px 16px; border-radius: 50px;'
        );
    
        // Initialize pagination
        $this->pagination->initialize($config);
    
        // Ambil halaman saat ini
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
    
        // Batasi data yang diambil sesuai dengan pagination dan query pencarian
        $this->db->limit($config['per_page'], $page);
        if ($query) {
            // Jika ada query pencarian, ambil produk yang sesuai dengan pencarian
            $this->db->like('nama_produk', $query);
        }
    
        // Ambil data produk sesuai dengan query pencarian dan pagination
        $q = $this->db->get('produk');
        $data['produk'] = $q->result_array();
    
        // Menghitung nomor urut produk pada halaman ini
        $start_number = $page + 1;
        $data['start_number'] = $start_number;
    
        // Menambahkan pagination links ke dalam data
        $data['pagination'] = $this->pagination->create_links();
    
        // Load the view
        $this->load->view("templates/header");
        $this->load->view("inventaris_tampil", $data);
        $this->load->view("templates/footer");
    }
    

    private function preprocessText($text){
    // Daftar stopword
    $stopword = ['yang', 'di', 'dan', 'dari', 'dengan', 'ke', 'kepada', 
        'oleh', 'pada', 'untuk', 'atau', 'tetapi', 'namun', 'sehingga', 'karena', 
        'agar', 'supaya', 'serta', 'juga', 'bahwa', 'apakah', 'siapa', 'dimana', 
        'kapan', 'bagaimana', 'berapa', 'kenapa', 'apa', 'siapa', 'mana', 'kapan', 
        'berapa', 'bagaimana', 'kenapa', 'adalah', 'ini', 'itu', 'tersebut'];
    
    // Inisialisasi Stemmer
    $stemmerFactory = new \Sastrawi\Stemmer\StemmerFactory();
    $stemmer = $stemmerFactory->createStemmer();

    // 1. Lowercasing
    $text = strtolower($text);

    // 2. Cleaning (Menghapus karakter non-alfabet)
    $text = preg_replace("/[^a-zA-Z ]/", " ", $text);

    // 3. Tokenization
    $tokens = explode(" ", $text);

    // 4. Stopword Removal
    $filteredTokens = array_filter($tokens, function ($token) use ($stopword) {
        return !in_array($token, $stopword) && $token !== "";
    });

    // 5. Stemming
    $stemmedTokens = array_map(function ($token) use ($stemmer) {
        return $stemmer->stem($token);
    }, $filteredTokens);

    // 6. Reconstructing
    return trim(implode(" ", $stemmedTokens));
}


public function tambah()
{
    $this->load->model("Mproduk");
    $this->load->library('session');
    $this->load->library('form_validation');
    $this->load->library('upload');

    $data['kategori'] = $this->Mproduk->get_kategori();

    $inputan = $this->input->post();

    // Validasi form
    $this->form_validation->set_rules("nama_produk", "Nama Produk", "required");
    $this->form_validation->set_rules("harga_sewa", "Harga/Hari", "required|numeric");
    $this->form_validation->set_rules("berat_produk", "Berat", "required|numeric");
    $this->form_validation->set_rules("stok", "Stok", "required|integer");
    $this->form_validation->set_rules(
        "id_kategori",
        "Kategori",
        "callback_validate_kategori"
    );
    $this->form_validation->set_rules("deskripsi_produk", "Deskripsi", "required");
    $this->form_validation->set_message("required", "%s wajib diisi");
    $this->form_validation->set_message("numeric", "%s harus berupa angka");
    $this->form_validation->set_message("integer", "%s harus berupa angka bulat");
    $this->form_validation->set_message(
        "validate_kategori",
        "Silakan pilih kategori yang valid"
    );

    if ($this->form_validation->run() == TRUE) {
        // Proses data yang valid
        $inputan['namapre'] = $this->preprocessText($inputan['nama_produk']);
        $inputan['deskripsipre'] = $this->preprocessText($inputan['deskripsi_produk']);

        // Konfigurasi dan upload file
        $config['upload_path'] = $this->config->item("assets_uploads");
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['file_name'] = uniqid();
        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto_produk')) {
            $upload_data = $this->upload->data();
            $inputan['foto_produk'] = $upload_data['file_name'];

            // Simpan data produk ke database
            $inputan['id_admin'] = 1; // Contoh ID admin
            $id_produk = $this->Mproduk->simpan($inputan);

            // Upload gambar tambahan
            if (!empty($_FILES['gambar_tambahan']['name'][0])) {
                $files = $_FILES;
                $count = count($_FILES['gambar_tambahan']['name']);
                $gambar_tambahan = [];

                for ($i = 0; $i < $count; $i++) {
                    $_FILES['file']['name'] = $files['gambar_tambahan']['name'][$i];
                    $_FILES['file']['type'] = $files['gambar_tambahan']['type'][$i];
                    $_FILES['file']['tmp_name'] = $files['gambar_tambahan']['tmp_name'][$i];
                    $_FILES['file']['error'] = $files['gambar_tambahan']['error'][$i];
                    $_FILES['file']['size'] = $files['gambar_tambahan']['size'][$i];

                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('file')) {
                        $upload_data = $this->upload->data();
                        $gambar_tambahan[] = [
                            'nama_gambar' => $upload_data['file_name'],
                            'id_produk' => $id_produk
                        ];
                    }
                }

                if (!empty($gambar_tambahan)) {
                    $this->Mproduk->simpan_gambar_tambahan($gambar_tambahan);
                }
            }

            // Set pesan sukses
            $this->session->set_flashdata('pesan_sukses', 'Data produk berhasil tersimpan');
            redirect('inventaris', 'refresh');
        } else {
            // Pesan error upload
            $this->session->set_flashdata('pesan_error', $this->upload->display_errors());
            redirect('inventaris/tambah');
        }
    }

    // Load form tambah produk
    $this->load->view("templates/header");
    $this->load->view("inventaris_tambah", $data);
    $this->load->view("templates/footer");
}

// Callback validasi kategori
public function validate_kategori($value)
{
    if (empty($value) || $value == '0') {
        return FALSE; // Jika opsi default dipilih
    }
    return TRUE; // Valid jika kategori dipilih
}

  
      
  
       function hapus($id_produk){
  
        $this->load->model("Mproduk");
        $this->Mproduk->hapus($id_produk);
        $this->session->set_flashdata('pesan_sukses','Data produk Telah Terhapus');
        redirect('inventaris','refresh');
  
       }
  
       function edit($id_produk)
{
    // Load model, library, dan data awal
    $this->load->model("Mproduk");
    $this->load->library('session');
    $this->load->library('form_validation');

    // Data produk untuk form
    $data["produk"] = $this->Mproduk->detail($id_produk);
    $data["kategori"] = $this->Mproduk->get_kategori();

    // Data gambar tambahan
    $data["gambar_tambahan"] = $this->Mproduk->get_gambar_tambahan($id_produk);

    // Proses form ubah data
    $inputan = $this->input->post();
    $this->form_validation->set_rules("nama_produk", "Nama Produk", "required");
    $this->form_validation->set_rules("harga_sewa", "Harga/Hari", "required|numeric");
    $this->form_validation->set_rules("berat_produk", "Berat", "required|numeric");
    $this->form_validation->set_rules("stok", "Stok", "required|integer");
    $this->form_validation->set_rules("id_kategori", "Kategori", "required");
    $this->form_validation->set_rules("deskripsi_produk", "Deskripsi", "required");
    $this->form_validation->set_message("required", "%s wajib diisi");
    $this->form_validation->set_message("numeric", "%s harus berupa angka");
    $this->form_validation->set_message("integer", "%s harus berupa angka bulat");

    // Jika validasi berhasil
    if ($this->form_validation->run() == TRUE) {
        // Proses update data utama produk
        $inputan['namapre'] = $this->preprocessText($inputan['nama_produk']);
        $inputan['deskripsipre'] = $this->preprocessText($inputan['deskripsi_produk']);
        $this->Mproduk->edit($inputan, $id_produk);

        // Proses upload gambar tambahan
        $config['upload_path'] = $this->config->item("assets_uploads");
        $config['allowed_types'] = 'gif|jpg|jpeg|png';
        $config['file_name'] = uniqid(); // Nama file unik
        $this->load->library('upload', $config);

        if (!empty($_FILES['gambar_tambahan']['name'][0])) {
            $files = $_FILES['gambar_tambahan'];
            $gambar_tambahan = [];

            // Proses setiap file yang diupload
            for ($i = 0; $i < count($files['name']); $i++) {
                $_FILES['file']['name'] = $files['name'][$i];
                $_FILES['file']['type'] = $files['type'][$i];
                $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
                $_FILES['file']['error'] = $files['error'][$i];
                $_FILES['file']['size'] = $files['size'][$i];

                // Upload file
                if ($this->upload->do_upload('file')) {
                    $upload_data = $this->upload->data();
                    $gambar_tambahan[] = [
                        'id_produk' => $id_produk,
                        'nama_gambar' => $upload_data['file_name']
                    ];
                }
            }

            // Simpan data gambar tambahan ke tabel gambar_produk
            if (!empty($gambar_tambahan)) {
                $this->Mproduk->simpan_gambar_tambahan($gambar_tambahan);
            }
        }

        $this->session->set_flashdata('pesan_sukses', 'Data produk dan gambar tambahan telah diubah');
        redirect('inventaris', 'refresh');
    }

    // Load tampilan edit produk
    $this->load->view("templates/header");
    $this->load->view("inventaris_edit", $data);
    $this->load->view("templates/footer");
}

  }