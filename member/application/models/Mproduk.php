<?php
class Mproduk extends CI_Model {
    public function tampil($limit, $offset) {
        $this->db->limit($limit, $offset);
        $query = $this->db->get('produk');
        return $query->result_array();
    }
    
    
    function tampil_produk_terbaru(){
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori');
        $this->db->order_by('id_produk', 'desc');
        $this->db->limit(6);  // Ambil 4 produk terbaru
        $q = $this->db->get();
        $d = $q->result_array();
        return $d;
    }

    function get_total_rows() {
        return $this->db->count_all("produk");
    }

    function detail_umum($id_produk) {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'produk.id_kategori = kategori.id_kategori', 'left');
        $this->db->where('produk.id_produk', $id_produk);
        $q = $this->db->get();
        return $q->row_array();
    }

    function get_all_produk_except($id_produk) {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'produk.id_kategori = kategori.id_kategori', 'left');
        $this->db->where('produk.id_produk !=', $id_produk);
        $q = $this->db->get();
        return $q->result_array();
    }
    

    public function cosine_similarity($text_a, $text_b)
    {
      
        if (empty($text_a) || empty($text_b)) {
            return 0;
        }

        // Pecah teks menjadi array kata dan bersihkan spasi tambahan
        $words_a = preg_split('/\s+/', trim($text_a));
        $words_b = preg_split('/\s+/', trim($text_b));

        // Hitung frekuensi kata
        $freq_a = array_count_values($words_a);
        $freq_b = array_count_values($words_b);

        // Gabungkan semua kata unik
        $all_words = array_unique(array_merge(array_keys($freq_a), array_keys($freq_b)));

        // Hitung vektor
        $vec_a = [];
        $vec_b = [];
        foreach ($all_words as $word) {
            $vec_a[] = $freq_a[$word] ?? 0;
            $vec_b[] = $freq_b[$word] ?? 0;
        }

        // Hitung cosine similarity
        $dot_product = array_sum(array_map(function ($x, $y) {
            return $x * $y;
        }, $vec_a, $vec_b));

        $magnitude_a = sqrt(array_sum(array_map(fn($x) => $x ** 2, $vec_a)));
        $magnitude_b = sqrt(array_sum(array_map(fn($x) => $x ** 2, $vec_b)));

        // Cegah pembagian dengan 0 jika magnitudo salah satu vektor 0
        if ($magnitude_a == 0 || $magnitude_b == 0) {
            return 0;
        }

        // Kembalikan similarity dengan pembulatan dua angka di belakang koma
        return round($dot_product / ($magnitude_a * $magnitude_b), 2);
    }

    // Fungsi untuk menghitung similarity dan mendapatkan produk yang direkomendasikan
    public function calculate_similarity($produk_terpilih, $produk_list)
    {
        $recommended_produk = [];

        // Ambil nama dan deskripsi produk yang dipilih
        $produk_terpilih_nama = $produk_terpilih['namapre'];
        $produk_terpilih_deskripsi = $produk_terpilih['deskripsipre'];

        foreach ($produk_list as $produk) {
            // Hitung similarity untuk nama dan deskripsi
            $similarity_nama = $this->cosine_similarity($produk_terpilih_nama, $produk['namapre']);
            $similarity_deskripsi = $this->cosine_similarity($produk_terpilih_deskripsi, $produk['deskripsipre']);

            // Hitung similarity rata-rata (nama + deskripsi)
            $produk['nilai_similarity'] = ($similarity_nama + $similarity_deskripsi) / 2;

            // Simpan produk dengan nilai similarity
            $recommended_produk[] = $produk;
        }

        // Urutkan berdasarkan nilai similarity tertinggi
        usort($recommended_produk, function ($a, $b) {
            return $b['nilai_similarity'] <=> $a['nilai_similarity'];
        });

        // Ambil top 6 produk yang direkomendasikan
        return array_slice($recommended_produk, 0, 6);
    }


    
    function detail($id_produk){
        $this->db->where('id_pengguna', $this->session->userdata("id_pengguna"));
        $this->db->where('id_produk', $id_produk);
        $this->db->join('kategori', 'produk.id_kategori = kategori.id_kategori', 'left');
        $q = $this->db->get("produk");
        $d = $q->row_array();

        return $d;
    }

    public function get_gambar_tambahan($id_produk)
{
    $this->db->where('id_produk', $id_produk);
    return $this->db->get('gambar_produk')->result_array();
}
    
    function ubah($inputan, $id){
        $config['upload_path'] = $this->config->item("assets_produk");
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        
        $this->load->library('upload', $config);
        $ngupload = $this->upload->do_upload("foto_produk");
        
        if ($ngupload) {
            $inputan['foto_produk'] = $this->upload->data("file_name");
        }
        $inputan['id_member'] = $this->session->userdata("id_member");

        $this->db->where('id_member', $this->session->userdata("id_member"));
        $this->db->where('id_produk', $id);
        $this->db->update('produk', $inputan);
    }

    function hapus($id_produk){
        $this->db->where('id_member', $this->session->userdata("id_member"));
        $this->db->where('id_produk', $id_produk);
        $this->db->delete('produk');
    }

  /*  function detail_umum($id_produk){
        $this->db->where('id_produk', $id_produk);
        $this->db->join('kategori', 'produk.id_kategori = kategori.id_kategori', 'left');
        $q = $this->db->get("produk");
        $d = $q->row_array();

        return $d; */
    
}


