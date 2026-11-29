-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Jan 2025 pada 12.38
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `griyawastra`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(255) NOT NULL,
  `email_admin` varchar(255) NOT NULL,
  `password_admin` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `email_admin`, `password_admin`) VALUES
(1, 'Mustafidh', 'mustafidh@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gambar_produk`
--

CREATE TABLE `gambar_produk` (
  `id_gambar` int(11) NOT NULL,
  `nama_gambar` varchar(255) NOT NULL,
  `id_produk` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `foto_kategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `foto_kategori`) VALUES
(1, 'Yogyakarta', 'kjog.jpg'),
(2, 'Surakarta', 'ksol.jpg'),
(3, 'Sunda', 'ksun.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `ukuran` varchar(5) NOT NULL,
  `id_produk` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id_pengembalian` int(11) NOT NULL,
  `id_penyewaan` int(11) NOT NULL,
  `kode_pengembalian` varchar(50) NOT NULL,
  `hari_terlewat` varchar(50) NOT NULL,
  `denda_kerusakan` int(11) NOT NULL,
  `gambar_kondisi` varchar(25) NOT NULL,
  `nama_ekspedisi` varchar(25) NOT NULL,
  `biaya_ekspedisi` int(11) NOT NULL,
  `total_pengembalian` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama_pengguna` varchar(255) NOT NULL,
  `email_pengguna` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_ktp` varchar(16) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `kode_kab_kota` int(11) NOT NULL,
  `nama_kab_pengguna` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama_pengguna`, `email_pengguna`, `password`, `no_ktp`, `no_hp`, `alamat`, `kode_kab_kota`, `nama_kab_pengguna`) VALUES
(1, 'Adi', 'adi@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', '3403041234567123', '0836373623', 'Salam, Patuk', 135, 'Gunung Kidul'),
(2, 'Notowijoyo', 'notowijoyo@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', '3403041234567123', '0876859585884', 'Notowijayan', 501, 'Yogyakarta');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyewaan`
--

CREATE TABLE `penyewaan` (
  `id_penyewaan` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `kode_transaksi` varchar(50) NOT NULL,
  `tgl_penyewaan` datetime NOT NULL,
  `tgl_kembali` datetime NOT NULL,
  `durasi_sewa` varchar(50) NOT NULL,
  `status_penyewaan` enum('Belum Bayar','Diproses','Dikirim','Disewa','Proses Verifikasi','Diverifikasi','Selesai','Dibatalkan') NOT NULL,
  `resi_ekspedisi` varchar(50) NOT NULL,
  `layanan_ekspedisi` varchar(100) NOT NULL,
  `nama_ekspedisi` varchar(100) NOT NULL,
  `biaya_ekspedisi` int(11) NOT NULL,
  `estimasi_ekspedisi` varchar(100) NOT NULL,
  `total_harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyewaan_detail`
--

CREATE TABLE `penyewaan_detail` (
  `id_penyewaan_detail` int(11) NOT NULL,
  `id_penyewaan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `nama_sewa` varchar(250) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `jumlah_sewa` int(11) NOT NULL,
  `ukuran_sewa` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `namapre` varchar(100) NOT NULL,
  `deskripsi_produk` text NOT NULL,
  `deskripsipre` text NOT NULL,
  `harga_sewa` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `ukuran_produk` varchar(50) DEFAULT NULL,
  `foto_produk` varchar(255) NOT NULL,
  `berat_produk` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `namapre`, `deskripsi_produk`, `deskripsipre`, `harga_sewa`, `stok`, `ukuran_produk`, `foto_produk`, `berat_produk`, `id_kategori`, `id_admin`) VALUES
(1, 'Kebaya Hitam Yogyakarta', 'kebaya hitam yogyakarta', 'Kebaya Hitam Yogyakarta adalah pilihan busana tradisional yang menyuguhkan kesan modern dengan sentuhan klasik. Mengusung warna hitam yang misterius dan elegan, kebaya ini dirancang dengan detail yang indah, memadukan keanggunan yang tak lekang oleh waktu dengan kehalusan jahitan yang memperlihatkan kualitas tinggi. Dihiasi dengan motif atau aksen yang khas Yogyakarta, kebaya ini cocok untuk berbagai acara formal maupun adat, memberikan nuansa yang anggun namun tetap kuat dengan akar budaya yang mendalam. Kenyamanan dan keindahannya menjadikan Kebaya Hitam Yogyakarta sebagai simbol kemewahan yang sederhana, sempurna untuk mereka yang ingin tampil anggun dengan sentuhan budaya yang khas.', 'kebaya hitam yogyakarta pilih busana tradisional suguh kesan modern sentuh klasik usung warna hitam misterius elegan kebaya rancang detail indah madu anggun tak lekang waktu halus jahit lihat kualitas tinggi hias motif aksen khas yogyakarta kebaya cocok bagai acara formal maupun adat beri nuansa anggun tetap kuat akar budaya dalam nyaman indah jadi kebaya hitam yogyakarta bagai simbol mewah sederhana sempurna mereka ingin tampil anggun sentuh budaya khas', 15000, 12, NULL, '678b3331012f91.jpg', 50, 1, 1),
(2, 'Kebaya Kuning Yogyakarta', 'kebaya kuning yogyakarta', 'Kebaya Kuning Yogyakarta adalah busana tradisional yang memancarkan kesegaran dan keceriaan, dengan warna kuning cerah yang melambangkan kebahagiaan dan semangat hidup. Desainnya yang elegan, dipadukan dengan sentuhan detail bordir atau aplikasi yang khas, menjadikan kebaya ini pilihan sempurna untuk acara adat atau perayaan istimewa. Kain yang digunakan tidak hanya memberikan kenyamanan, tetapi juga menciptakan tampilan yang anggun dan berkelas. Kebaya Kuning Yogyakarta mencerminkan keindahan budaya Jawa yang penuh dengan makna, menjadikannya pilihan ideal bagi mereka yang ingin tampil memukau dengan sentuhan tradisional yang tak lekang oleh waktu.', 'kebaya kuning yogyakarta busana tradisional pancar segar ceria warna kuning cerah melambang bahagia semangat hidup desain elegan padu sentuh detail bordir aplikasi khas jadi kebaya pilih sempurna acara adat raya istimewa kain guna tidak hanya beri nyaman cipta tampil anggun kelas kebaya kuning yogyakarta cermin indah budaya jawa penuh makna jadi pilih ideal bagi mereka ingin tampil pukau sentuh tradisional tak lekang waktu', 15000, 12, NULL, '678b33a15b52e1.jpg', 60, 1, 1),
(3, 'Kebaya Biru Dongker Yogyakarta', 'kebaya biru dongker yogyakarta', 'Kebaya Biru Dongker Yogyakarta adalah busana tradisional yang memancarkan kesan anggun dan penuh pesona dengan warna biru dongker yang elegan dan misterius. Desainnya yang anggun dipadu dengan sentuhan detail halus, menciptakan tampilan yang berkelas dan penuh nuansa. Dengan bordir atau aksen yang khas, kebaya ini memberi kesan mewah namun tetap mempertahankan unsur kesederhanaan yang elegan. Cocok untuk berbagai acara resmi atau adat, Kebaya Biru Dongker Yogyakarta memberikan kenyamanan sekaligus menonjolkan keindahan budaya Yogyakarta yang kaya. Pilihan sempurna untuk tampil dengan kesan anggun dan berwibawa, serta membawa nuansa tradisional yang khas.', 'kebaya biru dongker yogyakarta busana tradisional pancar kesan anggun penuh pesona warna biru dongker elegan misterius desain anggun padu sentuh detail halus cipta tampil kelas penuh nuansa bordir aksen khas kebaya beri kesan mewah tetap tahan unsur sederhana elegan cocok bagai acara resmi adat kebaya biru dongker yogyakarta beri nyaman sekaligus tonjol indah budaya yogyakarta kaya pilih sempurna tampil kesan anggun wibawa bawa nuansa tradisional khas', 13500, 10, NULL, '678b34208599d1.jpg', 50, 1, 1),
(4, 'Kebaya Biru Muda Yogyakarta', 'kebaya biru muda yogyakarta', 'Kebaya Biru Muda Yogyakarta adalah busana tradisional yang memancarkan kesan lembut dan anggun, dengan warna biru muda yang menenangkan dan menggambarkan kesejukan. Desain kebaya ini menonjolkan siluet yang elegan, dengan detail halus dan sentuhan bordir yang memberikan kesan mewah tanpa kehilangan kesederhanaan. Kebaya ini cocok dikenakan dalam berbagai acara adat maupun resmi, memberikan tampilan yang mempesona sekaligus memperlihatkan kedalaman budaya Yogyakarta. Dengan kenyamanan yang diutamakan, Kebaya Biru Muda Yogyakarta menjadikan pemakainya tampil anggun dengan sentuhan modern yang tetap terikat pada nilai-nilai tradisional.', 'kebaya biru muda yogyakarta busana tradisional pancar kesan lembut anggun warna biru muda tenang gambar sejuk desain kebaya tonjol siluet elegan detail halus sentuh bordir beri kesan mewah tanpa hilang sederhana kebaya cocok kena dalam bagai acara adat maupun resmi beri tampil pesona sekaligus lihat dalam budaya yogyakarta nyaman utama kebaya biru muda yogyakarta jadi maka tampil anggun sentuh modern tetap ikat nilai nilai tradisional', 14000, 14, NULL, '678b347eca7a11.jpg', 60, 1, 1),
(5, 'Kebaya Encim Modern Yogyakarta', 'kebaya encim modern yogyakarta', 'Kebaya Encim Modern Yogyakarta adalah perpaduan sempurna antara desain tradisional dan sentuhan kontemporer yang segar. Dengan garis potongan yang lebih modern, kebaya ini menghadirkan nuansa yang lebih ringan namun tetap kaya akan detail dan ornamen khas Encim, yang memberikan kesan elegan dan anggun. Dikenakan dengan kain berkualitas tinggi, kebaya ini nyaman dipakai dan cocok untuk berbagai acara, dari pertemuan formal hingga perayaan adat. Keunikan dari Kebaya Encim Modern Yogyakarta terletak pada keseimbangan antara tradisi yang dihormati dan gaya yang relevan dengan perkembangan zaman, menjadikannya pilihan ideal bagi mereka yang ingin tampil anggun dengan sentuhan modern yang penuh gaya.', 'kebaya encim modern yogyakarta padu sempurna antara desain tradisional sentuh kontemporer segar garis potong lebih modern kebaya hadir nuansa lebih ringan tetap kaya akan detail ornamen khas encim beri kesan elegan anggun kena kain kualitas tinggi kebaya nyaman pakai cocok bagai acara temu formal hingga raya adat uni kebaya encim modern yogyakarta letak imbang antara tradisi hormat gaya relevan kembang zaman jadi pilih ideal bagi mereka ingin tampil anggun sentuh modern penuh gaya', 15000, 10, NULL, '678b34fca93951.jpg', 60, 1, 1),
(6, 'Surjan Solo Pusaka', 'surjan solo pusaka', 'Surjan Solo Pusaka dirancang dengan motif tradisional yang sarat makna, melambangkan kedamaian dan kemakmuran. Cocok untuk dipakai dalam berbagai acara formal atau adat, surjan ini menghadirkan kesan megah dan penuh karakter dalam setiap helainya.', 'surjan solo pusaka rancang motif tradisional sarat makna melambang damai makmur cocok pakai dalam bagai acara formal adat surjan hadir kesan megah penuh karakter dalam tiap helai', 10000, 8, NULL, '678b374088a651.jpg', 50, 2, 1),
(7, 'Surjan Gagrak Yogyakarta', 'surjan gagrak yogyakarta', 'Surjan Gagrak Yogyakarta mengusung desain yang elegan dengan pola khas yang mencerminkan kearifan lokal. Dengan potongan yang rapi dan nyaman, surjan ini menjadi pilihan sempurna untuk menghadiri upacara adat atau pertemuan resmi dengan nuansa kebudayaan Jawa yang kuat.', 'surjan gagrak yogyakarta usung desain elegan pola khas cermin arif lokal potong rapi nyaman surjan jadi pilih sempurna hadir upacara adat temu resmi nuansa budaya jawa kuat', 10000, 10, NULL, '678b37956efa71.jpg', 50, 1, 1),
(8, 'Surjan Sidomulyo Yogyakarta', 'surjan sidomulyo yogyakarta', 'Surjan Sidomulyo Yogyakarta memiliki desain yang sederhana namun memancarkan keanggunan. Dikenal dengan motif yang bersih dan elegan, surjan ini sering dikenakan dalam acara adat, menonjolkan keindahan budaya Yogyakarta yang abadi dan kuat.', 'surjan sidomulyo yogyakarta milik desain sederhana pancar anggun kenal motif bersih elegan surjan sering kena dalam acara adat tonjol indah budaya yogyakarta abadi kuat', 10000, 12, NULL, '678b37e5b0e551.jpg', 50, 1, 1),
(9, 'Surjan Parang Solo', 'surjan parang solo', 'Surjan Parang Solo mengusung motif parang yang melambangkan kekuatan dan keteguhan. Dengan warna yang khas, surjan ini cocok untuk digunakan dalam acara yang lebih formal, memberikan kesan tegas dan berwibawa bagi pemakainya.', 'surjan parang solo usung motif parang melambang kuat teguh warna khas surjan cocok guna dalam acara lebih formal beri kesan tegas wibawa bagi maka', 10000, 9, NULL, '678b3845137451.jpg', 50, 2, 1),
(10, 'Surjan Kawung Surakarta', 'surjan kawung surakarta', 'Surjan Kawung Surakarta membawa sentuhan modern pada desain klasik Jawa. Motif kawung yang terkenal melambangkan keseimbangan hidup, menjadikannya pilihan ideal untuk menghadiri acara resmi atau tradisional dengan sentuhan budaya yang dalam.', 'surjan kawung surakarta bawa sentuh modern desain klasik jawa motif kawung kenal melambang imbang hidup jadi pilih ideal hadir acara resmi tradisional sentuh budaya dalam', 10000, 7, NULL, '678b38fbf11041.jpeg', 50, 2, 1),
(11, 'Lurik Merah Yogyakarta', 'lurik merah yogyakarta', 'Lurik Merah Yogyakarta mengusung warna merah yang mencolok, simbol semangat dan keberanian. Kain ini dirajut dengan garis-garis tegas yang saling berpotongan, menciptakan tampilan dinamis yang penuh energi, cocok untuk acara yang membutuhkan sentuhan berani dan kuat.', 'lurik merah yogyakarta usung warna merah colok simbol semangat berani kain rajut garis garis tegas saling potong cipta tampil dinamis penuh energi cocok acara butuh sentuh berani kuat', 12000, 12, NULL, '678b3972350251.jpg', 50, 1, 1),
(12, 'Lurik Hitam Solo', 'lurik hitam solo', 'Lurik Hitam Solo menampilkan warna hitam yang elegan, memberikan kesan misterius dan anggun. Dengan garis-garis lurik yang sederhana namun kuat, kain ini sering digunakan dalam acara adat untuk memberikan kesan formal dan berkelas.', 'lurik hitam solo tampil warna hitam elegan beri kesan misterius anggun garis garis lurik sederhana kuat kain sering guna dalam acara adat beri kesan formal kelas', 12000, 10, NULL, '678b39b7b00e01.jpg', 50, 2, 1),
(13, 'Lurik Biru Yogyakarta', 'lurik biru yogyakarta', 'Lurik Biru Yogyakarta memancarkan ketenangan dengan warna biru yang menenangkan. Garis lurik yang melintang dengan rapat menciptakan kesan stabil dan harmonis, cocok untuk mereka yang ingin tampil tenang namun tetap berwibawa dalam setiap acara.', 'lurik biru yogyakarta pancar tenang warna biru tenang garis lurik lintang rapat cipta kesan stabil harmonis cocok mereka ingin tampil tenang tetap wibawa dalam tiap acara', 12000, 14, NULL, '678b3a293fd951.jpg', 50, 1, 1),
(14, 'Lurik Coklat Solo', 'lurik coklat solo', 'Lurik Coklat Solo menawarkan warna coklat yang lembut dan natural, mencerminkan kedamaian dan ketenangan. Dengan kombinasi garis lurik yang melintang, kain ini sering dipilih untuk acara santai dan resmi yang mengutamakan kesan hangat dan sederhana.', 'lurik coklat solo tawar warna coklat lembut natural cermin damai tenang kombinasi garis lurik lintang kain sering pilih acara santai resmi utama kesan hangat sederhana', 12000, 9, NULL, '678b3a783c65d1.jpg', 50, 2, 1),
(15, 'Lurik Hijau Yogyakarta', 'lurik hijau yogyakarta', 'Lurik Hijau Yogyakarta mengusung warna hijau yang segar, menggambarkan kehidupan dan kesuburan. Garis lurik yang sejajar dengan variasi tebal dan tipis memberikan kesan alami, cocok untuk acara yang berhubungan dengan alam atau untuk menonjolkan kesan segar.', 'lurik hijau yogyakarta usung warna hijau segar gambar hidup subur garis lurik sejajar variasi tebal tipis beri kesan alami cocok acara hubung alam tonjol kesan segar', 12000, 11, NULL, '678b3ac0a03c31.jpg', 50, 1, 1),
(16, 'Lurik Kuning Surakarta', 'lurik kuning surakarta', 'Lurik Kuning Surakarta menawarkan warna kuning cerah yang melambangkan kebahagiaan dan kemakmuran. Dengan garis lurik yang rapi dan tegas, kain ini sering dipilih untuk acara-acara yang merayakan kesuksesan dan kebahagiaan, memberikan kesan ceria dan optimis.', 'lurik kuning surakarta tawar warna kuning cerah melambang bahagia makmur garis lurik rapi tegas kain sering pilih acara acara raya sukses bahagia beri kesan ceria optimis', 12000, 8, NULL, '678b3b061225a1.jpg', 50, 2, 1),
(17, 'Beskap Payet Hijau Yogyakarta', 'beskap payet hijau yogyakarta', 'Beskap Payet Hijau Yogyakarta adalah busana adat yang memancarkan kesan elegan dan segar, dengan dominasi warna hijau yang melambangkan keharmonisan dan kehidupan. Dihiasi dengan payet yang halus di beberapa bagian, beskap ini memberikan sentuhan mewah tanpa mengurangi keanggunan desain tradisional. Dengan potongan yang pas dan bahan berkualitas, beskap ini memberikan kenyamanan maksimal bagi pemakainya, cocok untuk berbagai acara resmi atau upacara adat. Keindahan warna hijau yang lembut berpadu dengan detail payet yang cermat menjadikannya pilihan sempurna untuk tampil anggun dan penuh pesona dalam setiap kesempatan, dengan tetap menjaga nilai-nilai budaya Yogyakarta yang mendalam.', 'beskap payet hijau yogyakarta busana adat pancar kesan elegan segar dominasi warna hijau melambang harmonis hidup hias payet halus beberapa bagi beskap beri sentuh mewah tanpa kurang anggun desain tradisional potong pas bahan kualitas beskap beri nyaman maksimal bagi maka cocok bagai acara resmi upacara adat indah warna hijau lembut padu detail payet cermat jadi pilih sempurna tampil anggun penuh pesona dalam tiap sempat tetap jaga nilai nilai budaya yogyakarta dalam', 13000, 10, NULL, '678b3b6d23af81.jpg', 60, 1, 1),
(18, 'Beskap Payet Biru Yogyakarta', 'beskap payet biru yogyakarta', 'Beskap Payet Biru Yogyakarta adalah pilihan busana adat yang memadukan keanggunan klasik dengan kilau kemewahan. Dibalut dengan warna biru yang menenangkan, beskap ini dihiasi dengan detail payet halus yang menambah kesan glamor namun tetap mempertahankan nuansa tradisional Yogyakarta. Desainnya yang rapi dan terstruktur, dipadu dengan sentuhan payet yang bersinar, menciptakan penampilan yang memukau dan penuh pesona. Cocok untuk acara formal atau upacara adat, beskap ini memberikan kesan anggun dan berkelas, sekaligus menonjolkan kekayaan budaya Jawa yang tetap relevan di era modern. Beskap Payet Biru Yogyakarta adalah simbol dari perpaduan antara keindahan warisan budaya dan sentuhan elegansi masa kini.', 'beskap payet biru yogyakarta pilih busana adat madu anggun klasik kilau mewah balut warna biru tenang beskap hias detail payet halus tambah kesan glamor tetap tahan nuansa tradisional yogyakarta desain rapi struktur padu sentuh payet sinar cipta tampil pukau penuh pesona cocok acara formal upacara adat beskap beri kesan anggun kelas sekaligus tonjol kaya budaya jawa tetap relevan era modern beskap payet biru yogyakarta simbol padu antara indah waris budaya sentuh elegansi masa kini', 14000, 10, NULL, '678b3badf26d91.jpg', 50, 1, 1),
(19, 'Beskap Hewes Hijau Sage Yogyakarta', 'beskap hewes hijau sage yogyakarta', 'Beskap Hewes Hijau Sage Yogyakarta adalah busana adat Jawa yang elegan dan penuh makna. Dengan warna hijau sage yang lembut, beskap ini memancarkan kesan segar dan tenang, sekaligus menggambarkan keharmonisan dan kebijaksanaan. Desainnya yang klasik dipadukan dengan sentuhan modern menjadikannya pilihan sempurna untuk berbagai acara adat maupun formal. Dikenakan dengan lapisan kain halus dan nyaman, beskap ini dirancang untuk memberikan kesan anggun tanpa mengurangi kemewahan. Ideal bagi mereka yang ingin tampil dengan kesan elegan namun tetap berakar pada tradisi Yogyakarta. Beskap Hewes Hijau Sage Yogyakarta membawa pesona dan karisma dalam setiap langkah.', 'beskap hewes hijau sage yogyakarta busana adat jawa elegan penuh makna warna hijau sage lembut beskap pancar kesan segar tenang sekaligus gambar harmonis bijaksana desain klasik padu sentuh modern jadi pilih sempurna bagai acara adat maupun formal kena lapis kain halus nyaman beskap rancang beri kesan anggun tanpa kurang mewah ideal bagi mereka ingin tampil kesan elegan tetap akar tradisi yogyakarta beskap hewes hijau sage yogyakarta bawa pesona karisma dalam tiap langkah', 14000, 8, NULL, '678b3bff50bbf1.jpg', 60, 1, 1),
(20, 'Beskap Hewes Tosca Yogyakarta', 'beskap hewes tosca yogyakarta', 'Beskap Hewes Tosca Yogyakarta adalah busana adat yang memancarkan kesan elegan dan penuh makna. Dengan warna tosca yang menyejukkan dan menggambarkan kedamaian, beskap ini dirancang untuk menonjolkan keanggunan pemakainya dalam setiap kesempatan. Motif yang dihadirkan tetap mempertahankan nilai-nilai tradisional Yogyakarta, sementara potongan modernnya memberikan kenyamanan dan gaya yang tetap relevan. Beskap Hewes Tosca ini cocok untuk berbagai acara adat maupun formal, memberikan sentuhan budaya Jawa yang mendalam namun tetap tampil segar dan kontemporer. Setiap detail pada beskap ini mencerminkan kemewahan yang bersahaja, menjadikannya pilihan sempurna bagi mereka yang ingin tampil dengan nuansa tradisional Yogyakarta yang penuh pesona.', 'beskap hewes tosca yogyakarta busana adat pancar kesan elegan penuh makna warna tosca sejuk gambar damai beskap rancang tonjol anggun maka dalam tiap sempat motif hadir tetap tahan nilai nilai tradisional yogyakarta sementara potong modern beri nyaman gaya tetap relevan beskap hewes tosca cocok bagai acara adat maupun formal beri sentuh budaya jawa dalam tetap tampil segar kontemporer tiap detail beskap cermin mewah sahaja jadi pilih sempurna bagi mereka ingin tampil nuansa tradisional yogyakarta penuh pesona', 14000, 3, NULL, '678b3c4090eda1.jpg', 65, 1, 1),
(21, 'Beskap Payet Abu Solo', 'beskap payet abu solo', 'Beskap Payet Abu Solo adalah perpaduan sempurna antara kemewahan dan tradisi khas Surakarta. Dikenal dengan sentuhan payet yang elegan di bagian tertentu, beskap ini menghadirkan kilau yang menambah kesan anggun dan prestisius pada setiap pemakainya. Warna abu yang lembut dan elegan membawa kesan klasik namun tetap modern, cocok untuk acara resmi maupun upacara adat yang penuh makna. Dengan desain yang memperhatikan detail dan kenyamanan, beskap ini melambangkan kecanggihan dan kebanggaan budaya Solo, menjadikannya pilihan utama bagi mereka yang ingin tampil dengan nuansa budaya yang kaya sekaligus penuh gaya. Beskap Payet Abu Solo adalah bukti bahwa tradisi dan kemewahan dapat berjalan seiring, menciptakan penampilan yang memukau dan penuh kehormatan.', 'beskap payet abu solo padu sempurna antara mewah tradisi khas surakarta kenal sentuh payet elegan bagi tentu beskap hadir kilau tambah kesan anggun prestisius tiap maka warna abu lembut elegan bawa kesan klasik tetap modern cocok acara resmi maupun upacara adat penuh makna desain perhati detail nyaman beskap melambang canggih bangga budaya solo jadi pilih utama bagi mereka ingin tampil nuansa budaya kaya sekaligus penuh gaya beskap payet abu solo bukti tradisi mewah dapat jalan iring cipta tampil pukau penuh hormat', 13000, 6, NULL, '678b3c9e7a5e31.jpg', 60, 2, 1),
(22, 'Kain Dodot Motif Gringsing Surakarta', 'kain dodot motif gringsing surakarta', 'Kain Dodot Motif Gringsing Surakarta adalah kain tradisional yang memancarkan keindahan dan filosofi dalam setiap helainya. Motif Gringsing, yang terinspirasi dari pola-pola geometris yang saling bertautan, melambangkan keberanian dan kekuatan dalam menghadapi tantangan hidup. Kain ini sering digunakan dalam berbagai upacara adat penting, mencerminkan kedalaman budaya Surakarta yang kaya akan makna. Dengan desain yang elegan dan tekstur yang nyaman, Kain Dodot Motif Gringsing menjadi pilihan tepat untuk mereka yang ingin tampil anggun namun penuh makna dalam setiap acara, sekaligus menjaga warisan budaya Jawa yang abadi.', 'kain dodot motif gringsing surakarta kain tradisional pancar indah filosofi dalam tiap helai motif gringsing inspirasi pola pola geometris saling taut melambang berani kuat dalam hadap tantang hidup kain sering guna dalam bagai upacara adat penting cermin dalam budaya surakarta kaya akan makna desain elegan tekstur nyaman kain dodot motif gringsing jadi pilih tepat mereka ingin tampil anggun penuh makna dalam tiap acara sekaligus jaga waris budaya jawa abadi', 10000, 10, NULL, '678b3d508e1521.jpg', 50, 2, 1),
(23, 'Kain Dodot Motif Sidomukti Yogyakarta', 'kain dodot motif sidomukti yogyakarta', 'Kain Dodot Motif Sidomukti Yogyakarta adalah pilihan kain tradisional yang sarat akan makna dan keindahan. Dengan motif Sidomukti yang melambangkan kemakmuran dan harapan untuk mencapai keberuntungan, kain ini sering dipilih untuk berbagai acara penting, seperti pernikahan atau upacara adat. Desainnya yang elegan dan halus mencerminkan filosofi Jawa yang mendalam, menggabungkan keindahan alam dengan simbol kehidupan yang sejahtera. Kain Dodot Sidomukti ini memberikan tampilan yang anggun dan penuh makna, menjadikannya pilihan sempurna bagi mereka yang ingin mengenakan busana adat dengan nuansa budaya Yogyakarta yang kuat dan penuh arti.', 'kain dodot motif sidomukti yogyakarta pilih kain tradisional sarat akan makna indah motif sidomukti melambang makmur harap capai untung kain sering pilih bagai acara penting seperti nikah upacara adat desain elegan halus cermin filosofi jawa dalam gabung indah alam simbol hidup sejahtera kain dodot sidomukti beri tampil anggun penuh makna jadi pilih sempurna bagi mereka ingin kena busana adat nuansa budaya yogyakarta kuat penuh arti', 10000, 10, NULL, '678b3d7eb92c21.jpg', 50, 1, 1),
(24, 'Kain Dodot Motif Parang Rusak Surakarta', 'kain dodot motif parang rusak surakarta', 'Kain Dodot Motif Parang Rusak Surakarta adalah karya seni tradisional yang penuh dengan makna dan simbolisme. Motif Parang Rusak, yang terkenal di Surakarta, melambangkan kekuatan, keagungan, dan keberanian, mencerminkan filosofi tentang kehidupan yang penuh tantangan namun tetap teguh dan kokoh. Kain ini biasanya digunakan dalam acara-acara adat besar, seperti pernikahan atau upacara kerajaan, untuk menambah kesan megah dan sakral. Dengan desain yang berani dan penuh detail, Kain Dodot Parang Rusak memberikan nuansa yang anggun sekaligus kuat, menjadikannya pilihan yang sempurna untuk memperkuat kesan tradisional dan kebanggaan budaya Surakarta dalam setiap kesempatan.', 'kain dodot motif parang rusak surakarta karya seni tradisional penuh makna simbolisme motif parang rusak kenal surakarta melambang kuat agung berani cermin filosofi tentang hidup penuh tantang tetap teguh kokoh kain biasa guna dalam acara acara adat besar seperti nikah upacara raja tambah kesan megah sakral desain berani penuh detail kain dodot parang rusak beri nuansa anggun sekaligus kuat jadi pilih sempurna kuat kesan tradisional bangga budaya surakarta dalam tiap sempat', 10000, 10, NULL, '678b3db7494b81.jpg', 50, 2, 1),
(25, 'Kain Dodot Motif Kawung Yogyakarta', 'kain dodot motif kawung yogyakarta', 'Kain Dodot Motif Kawung Yogyakarta adalah simbol keanggunan yang menggabungkan filosofi mendalam dengan keindahan desain. Motif Kawung, yang berbentuk lingkaran-lingkaran yang saling terhubung, melambangkan kesempurnaan, keseimbangan, dan siklus kehidupan. Kain ini sering digunakan dalam upacara adat penting, memberikan nuansa sakral dan penuh makna. Dengan tekstur yang halus dan desain yang terperinci, Kain Dodot Motif Kawung menghadirkan pesona yang khas Yogyakarta, memancarkan kesan anggun dan berkelas. Pilihan sempurna untuk mereka yang ingin menonjolkan nilai-nilai tradisional yang tetap relevan dalam setiap kesempatan.', 'kain dodot motif kawung yogyakarta simbol anggun gabung filosofi dalam indah desain motif kawung bentuk lingkar lingkar saling hubung melambang sempurna imbang siklus hidup kain sering guna dalam upacara adat penting beri nuansa sakral penuh makna tekstur halus desain perinci kain dodot motif kawung hadir pesona khas yogyakarta pancar kesan anggun kelas pilih sempurna mereka ingin tonjol nilai nilai tradisional tetap relevan dalam tiap sempat', 10000, 10, NULL, '678b3e142c5f11.jpg', 50, 1, 1),
(26, 'Blangkon Gagrak Solo', 'blangkon gagrak solo', 'Blangkon Gagrak Solo adalah representasi sempurna dari keanggunan dan kekayaan tradisi Jawa yang khas dari kota Solo. Dengan desain yang lebih tegas dan penuh karakter, blangkon ini memadukan elemen klasik dengan sentuhan kontemporer yang menjadikannya pilihan ideal untuk acara resmi maupun adat. Dibuat dengan perhatian penuh pada detail, blangkon Gagrak Solo menonjolkan keserasian warna dan motif yang kaya makna, melambangkan kebijaksanaan, kehormatan, dan kedamaian. Setiap lipatan dan jahitan pada blangkon ini mencerminkan filosofi budaya Solo yang mendalam, membuatnya lebih dari sekadar aksesoris kepala melainkan simbol kebanggaan dan identitas yang akan melengkapi penampilan Anda dengan sentuhan autentik Solo yang tak terlupakan.', 'blangkon gagrak solo representasi sempurna anggun kaya tradisi jawa khas kota solo desain lebih tegas penuh karakter blangkon madu elemen klasik sentuh kontemporer jadi pilih ideal acara resmi maupun adat buat perhati penuh detail blangkon gagrak solo tonjol serasi warna motif kaya makna melambang bijaksana hormat damai tiap lipat jahit blangkon cermin filosofi budaya solo dalam buat lebih sekadar aksesoris kepala lain simbol bangga identitas akan lengkap tampil anda sentuh autentik solo tak lupa', 8000, 4, NULL, '678b3e5b503371.jpg', 55, 2, 1),
(27, 'Blangkon Kembang Gedang Modang Yogyakarta', 'blangkon kembang gedang modang yogyakarta', 'Blangkon Kembang Gedang Modang Yogyakarta adalah aksesoris kepala tradisional yang memancarkan keindahan seni dan filosofi budaya Jawa. Dengan motif khas kembang gedang yang melambangkan kemakmuran dan keberkahan, blangkon ini menggunakan warna modang, perpaduan nuansa cokelat keemasan yang memberikan kesan mewah dan hangat. Terbuat dari bahan berkualitas tinggi, blangkon ini dirancang untuk kenyamanan maksimal saat dikenakan, menjadikannya pilihan sempurna untuk melengkapi busana adat Gagrak Yogyakarta pada acara tradisional maupun resmi. Blangkon ini tidak hanya menjadi simbol kebanggaan budaya, tetapi juga sentuhan estetika yang memperkuat keunikan gaya Anda.', 'blangkon kembang gedang modang yogyakarta aksesoris kepala tradisional pancar indah seni filosofi budaya jawa motif khas kembang gedang melambang makmur berkah blangkon guna warna modang padu nuansa cokelat emas beri kesan mewah hangat buat bahan kualitas tinggi blangkon rancang nyaman maksimal saat kena jadi pilih sempurna lengkap busana adat gagrak yogyakarta acara tradisional maupun resmi blangkon tidak hanya jadi simbol bangga budaya sentuh estetika kuat uni gaya anda', 8000, 15, NULL, '678b3ea67ef5f1.jpg', 60, 1, 1),
(28, 'Blangkon Slewah Mrutu Sewu Yogyakarta', 'blangkon slewah mrutu sewu yogyakarta', 'Blangkon Slewah Mrutu Sewu Yogyakarta ini hadir dengan desain yang benar-benar unik dan penuh kejutan. Dikenal dengan ciri khasnya yang satu sisi memiliki warna dan motif berbeda dari sisi lainnya, blangkon ini menggambarkan keseimbangan antara dua dunia yang bertemu dalam harmoni. Sisi pertama mengusung motif Slewah yang elegan, sementara sisi lainnya menampilkan pola Mrutu Sewu yang kaya akan simbol harapan dan berkah. Perpaduan warna yang berbeda di kedua sisi memberikan sentuhan modern tanpa menghilangkan nilai tradisi, menjadikannya pilihan tepat bagi mereka yang ingin tampil beda dengan tetap menjaga akar budaya Jawa. Blangkon ini bukan hanya sekadar aksesoris, tetapi karya seni yang berbicara tentang dualitas, keseimbangan, dan kekayaan budaya Yogyakarta yang abadi.', 'blangkon slewah mrutu sewu yogyakarta hadir desain benar benar unik penuh kejut kenal ciri khas satu sisi milik warna motif beda sisi lain blangkon gambar imbang antara dua dunia temu dalam harmoni sisi pertama usung motif slewah elegan sementara sisi lain tampil pola mrutu sewu kaya akan simbol harap berkah padu warna beda dua sisi beri sentuh modern tanpa hilang nilai tradisi jadi pilih tepat bagi mereka ingin tampil beda tetap jaga akar budaya jawa blangkon bukan hanya sekadar aksesoris karya seni bicara tentang dualitas imbang kaya budaya yogyakarta abadi', 9000, 18, NULL, '678b3eee6b6771.jpg', 50, 1, 1),
(29, 'Blangkon Hijau Polkadot Larasati Yogyakarta', 'blangkon hijau polkadot larasati yogyakarta', 'Blangkon Hijau Polkadot Larasati Yogyakarta merupakan perpaduan unik antara desain tradisional dan sentuhan modern. Dengan dasar warna hijau segar yang melambangkan harmoni, blangkon ini dihiasi motif polkadot yang memberikan kesan dinamis dan berkarakter. Nama \"Larasati\" merefleksikan keanggunan dan keunikan budaya Yogyakarta yang kental. Terbuat dari bahan berkualitas tinggi, blangkon ini dirancang untuk memberikan kenyamanan saat dikenakan, baik untuk acara resmi, tradisional, maupun gaya kasual yang ingin tetap berakar pada nilai budaya Jawa. Cocok bagi Anda yang ingin tampil beda dengan tetap menghormati tradisi.', 'blangkon hijau polkadot larasati yogyakarta rupa padu unik antara desain tradisional sentuh modern dasar warna hijau segar melambang harmoni blangkon hias motif polkadot beri kesan dinamis karakter nama larasati refleksi anggun uni budaya yogyakarta kental buat bahan kualitas tinggi blangkon rancang beri nyaman saat kena baik acara resmi tradisional maupun gaya kasual ingin tetap akar nilai budaya jawa cocok bagi anda ingin tampil beda tetap hormat tradisi', 8000, 20, NULL, '678b3f23bc75a1.jpg', 55, 1, 1),
(30, 'Blangkon Putih Tulang Pinggiran Ulo Gunung Yogyakarta', 'blangkon putih tulang pinggir ulo gunung yogyakarta', 'Blangkon Putih Tulang Pinggiran Ulo Gunung Yogyakarta adalah aksesoris kepala tradisional khas Jawa yang memancarkan nuansa elegan dan autentik. Terbuat dari kain berkualitas tinggi dengan dominasi warna putih tulang, blangkon ini dihiasi motif pinggiran ulo gunung yang rumit dan simbolis, melambangkan kebijaksanaan dan kekuatan. Cocok untuk melengkapi busana adat Gagrak Yogyakarta, blangkon ini dirancang dengan kenyamanan maksimal sehingga pas dikenakan dalam berbagai acara resmi maupun tradisional. Blangkon ini juga merepresentasikan perpaduan antara nilai budaya dan gaya modern, menjadikannya pilihan ideal bagi pecinta tradisi Jawa.', 'blangkon putih tulang pinggir ulo gunung yogyakarta aksesoris kepala tradisional khas jawa pancar nuansa elegan autentik buat kain kualitas tinggi dominasi warna putih tulang blangkon hias motif pinggir ulo gunung rumit simbolis melambang bijaksana kuat cocok lengkap busana adat gagrak yogyakarta blangkon rancang nyaman maksimal pas kena dalam bagai acara resmi maupun tradisional blangkon representasi padu antara nilai budaya gaya modern jadi pilih ideal bagi cinta tradisi jawa', 8000, 10, NULL, '678b3f5c8ee2f1.jpg', 80, 1, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `komentar` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `gambar_produk`
--
ALTER TABLE `gambar_produk`
  ADD PRIMARY KEY (`id_gambar`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_pengguna` (`id_pengguna`,`id_produk`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id_pengembalian`),
  ADD KEY `id_penyewaan` (`id_penyewaan`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indeks untuk tabel `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD PRIMARY KEY (`id_penyewaan`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indeks untuk tabel `penyewaan_detail`
--
ALTER TABLE `penyewaan_detail`
  ADD PRIMARY KEY (`id_penyewaan_detail`),
  ADD KEY `id_penyewaan` (`id_penyewaan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_kategori` (`id_kategori`,`id_admin`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indeks untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `id_pengguna` (`id_pengguna`,`id_produk`),
  ADD KEY `id_produk` (`id_produk`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `gambar_produk`
--
ALTER TABLE `gambar_produk`
  MODIFY `id_gambar` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id_pengembalian` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `penyewaan`
--
ALTER TABLE `penyewaan`
  MODIFY `id_penyewaan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `penyewaan_detail`
--
ALTER TABLE `penyewaan_detail`
  MODIFY `id_penyewaan_detail` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `gambar_produk`
--
ALTER TABLE `gambar_produk`
  ADD CONSTRAINT `gambar_produk_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_2` FOREIGN KEY (`id_penyewaan`) REFERENCES `penyewaan` (`id_penyewaan`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Ketidakleluasaan untuk tabel `penyewaan`
--
ALTER TABLE `penyewaan`
  ADD CONSTRAINT `penyewaan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penyewaan_detail`
--
ALTER TABLE `penyewaan_detail`
  ADD CONSTRAINT `penyewaan_detail_ibfk_1` FOREIGN KEY (`id_penyewaan`) REFERENCES `penyewaan` (`id_penyewaan`) ON DELETE CASCADE ON UPDATE NO ACTION,
  ADD CONSTRAINT `penyewaan_detail_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `produk_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Ketidakleluasaan untuk tabel `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `ulasan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
