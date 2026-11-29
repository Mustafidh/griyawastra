<?php
class Mproduk extends CI_Model {
    function tampil(){
        $q = $this->db->get("produk");

        $d = $q->result_array();

        return $d;

    }
    
    public function get_total_produk() {
        return $this->db->count_all('produk'); // Hitung total data dalam tabel produk
    }
    
    public function get_produk_pagination($limit, $start) {
        $this->db->limit($limit, $start);
        $query = $this->db->get('produk');
        return $query->result_array();
    }
    

    function detail($id_produk){
        $this->db->where('id_produk', $id_produk);
        $q = $this->db->get("produk");

        $d = $q->row_array();
        return $d;
    }

    function simpan($inputan)
{
    // Konfigurasi upload
    $config['upload_path'] = $this->config->item("assets_uploads");
    $config['allowed_types'] = 'gif|jpg|jpeg|png';
    $config['file_name'] = uniqid(); // Nama file unik

    $this->load->library('upload', $config);

    // Upload gambar utama
    $ngupload = $this->upload->do_upload("foto_produk");
    if ($ngupload) {
        $inputan['foto_produk'] = $this->upload->data("file_name");
    }

    $this->db->insert('produk', [
        'nama_produk' => $inputan['nama_produk'],
        'namapre' => $inputan['namapre'],
        'harga_sewa' => $inputan['harga_sewa'],
        'berat_produk' => $inputan['berat_produk'],
        'stok' => $inputan['stok'],
        'id_kategori' => $inputan['id_kategori'],
        'deskripsi_produk' => $inputan['deskripsi_produk'],
        'deskripsipre' => $inputan['deskripsipre'],
        'foto_produk' => $inputan['foto_produk'],
        'id_admin' => $inputan['id_admin'],
    ]);

    return $this->db->insert_id();
}

public function hapus($id_produk)
    {
        // Menghapus data dari tabel 'produk' berdasarkan id_produk
        $this->db->where('id_produk', $id_produk);
        return $this->db->delete('produk'); // Return true jika berhasil, false jika gagal
    }

public function simpan_gambar_tambahan($gambar_tambahan)
{
    // Insert batch data gambar tambahan ke tabel gambar_produk
    $this->db->insert_batch('gambar_produk', $gambar_tambahan);
}

public function get_gambar_tambahan($id_produk)
{
    $this->db->where('id_produk', $id_produk);
    return $this->db->get('gambar_produk')->result_array();
}


function edit($inputan, $id_produk)
{
    // Konfigurasi upload
    $config['upload_path'] = $this->config->item("assets_uploads");
    $config['allowed_types'] = 'gif|jpg|jpeg|png';
    $config['file_name'] = uniqid(); // Nama file unik

    $this->load->library('upload', $config);

    // Upload gambar utama (jika ada)
    if (!empty($_FILES['foto_produk']['name'])) {
        $ngupload = $this->upload->do_upload("foto_produk");
        if ($ngupload) {
            $inputan['foto_produk'] = $this->upload->data("file_name");
        } else {
            // Jika upload gagal, tampilkan error (opsional)
            return [
                'status' => false,
                'error' => $this->upload->display_errors(),
            ];
        }
    } else {
        // Jika tidak ada file baru, hapus key 'foto_produk' dari $inputan
        unset($inputan['foto_produk']);
    }

    // Update data produk
    $this->db->where('id_produk', $id_produk);
    $this->db->update('produk', [
        'nama_produk' => $inputan['nama_produk'],
        'namapre' => $inputan['namapre'],
        'harga_sewa' => $inputan['harga_sewa'],
        'berat_produk' => $inputan['berat_produk'],
        'stok' => $inputan['stok'],
        'id_kategori' => $inputan['id_kategori'],
        'deskripsi_produk' => $inputan['deskripsi_produk'],
        'deskripsipre' => $inputan['deskripsipre'],
    ] + (isset($inputan['foto_produk']) ? ['foto_produk' => $inputan['foto_produk']] : []));

}



    public function get_kategori()
    {
        return $this->db->get('kategori')->result_array();
    }
}