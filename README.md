# Griyawastra - Sistem Informasi Penyewaan Busana Adat Jawa

Aplikasi web penyewaan pakaian adat Jawa (Gagrak Yogyakarta & Solo) yang dilengkapi dengan sistem rekomendasi produk otomatis menggunakan metode **Content-Based Filtering** dan **Cosine Similarity**.

## Fitur Utama

* **Katalog & Penyewaan Produk:** Menampilkan daftar pakaian adat Jawa lengkap dengan detail harga sewa, stok, berat produk, kategori, keranjang belanja, serta ulasan dan rating pelanggan.
* **Rekomendasi Produk Otomatis:** Menampilkan 6 produk paling relevan pada halaman detail produk berdasarkan kemiripan **Nama Produk** dan **Deskripsi Produk** menggunakan *Content-Based Filtering* & *Cosine Similarity*.
* **Alamat & Cek Ongkir Otomatis (RajaOngkir API):** Pemilihan provinsi/kota tujuan pengiriman dan perhitungan biaya ongkos kirim secara *real-time* berdasarkan berat total pakaian yang disewa.
* **Pembayaran Online Terintegrasi (Midtrans):** Proses pembayaran sewa dan ongkos kirim yang aman dan otomatis menggunakan *Midtrans Snap* (mendukung Virtual Account, QRIS, E-Wallet, dll.).
* **Manajemen Inventaris & Transaksi (Admin):** Fitur kelola produk yang otomatis menjalankan *text preprocessing* (lowercasing, cleaning, tokenization, stopword removal, dan stemming menggunakan Sastrawi) serta pemantauan status penyewaan.

## Teknologi yang Digunakan

* **Framework:** CodeIgniter 3 (PHP)
* **Database:** MySQL (`griyawastra`)
* **Algoritma & NLP:** Content-Based Filtering, Cosine Similarity, & Sastrawi (Stemming Bahasa Indonesia)
* **API & Integrasi Pihak Ketiga:**
  * **RajaOngkir API** (Perhitungan ongkos kirim & data wilayah)
  * **Midtrans Payment Gateway** (Pemrosesan pembayaran *online*)

## Cara Menjalankan Demo (Lokal)

1. **Clone repositori ini** ke dalam folder `htdocs` (XAMPP) atau `www` (Laragon):
   ```bash
   git clone https://github.com
   ```
2. **Import Database:**
   * Buka `http://localhost/phpmyadmin`
   * Buat database baru bernama `griyawastra`
   * Import file `.sql` yang tersedia di folder proyek.
3. **Konfigurasi Koneksi:**
   * Sesuaikan pengaturan `base_url` di `application/config/config.php` dan koneksi database di `application/config/database.php`.
4. **Jalankan Aplikasi:**
   * Buka browser dan akses `http://localhost/griyawastra`

---
*Final Project Matakuliah Sistem Rekomendasi - Universitas Amikom Yogyakarta (2025)*
