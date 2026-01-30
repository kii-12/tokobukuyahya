-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 30, 2026 at 01:13 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_buku`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Novel / Fiksi'),
(2, 'Buku Pelajaran / Pendidikan'),
(3, 'Buku Motivasi & Pengembangan Diri'),
(4, 'Buku Anak'),
(5, 'Buku Agama / Religi'),
(6, 'Pulpen'),
(7, 'Pensil'),
(8, 'Penghapus'),
(9, 'Penggaris'),
(10, 'Buku Tulis'),
(11, 'Pensil Gambar'),
(12, 'Cat Air'),
(13, 'Kuas Lukis'),
(14, 'Spidol'),
(15, 'Kanvas');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id_order` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `tgl_pesan` datetime DEFAULT current_timestamp(),
  `total_bayar` decimal(10,2) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  `status_pesanan` enum('Pending','Diproses','Dikirim','Selesai','Dibatalkan') DEFAULT 'Pending',
  `metode_pembayaran` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id_order`, `id_user`, `tgl_pesan`, `total_bayar`, `alamat_pengiriman`, `status_pesanan`, `metode_pembayaran`) VALUES
(6, 5, '2026-01-29 09:25:55', 23232.00, 'padlan | sdsd (Telp: 082272255012)', 'Selesai', 'Transfer Bank'),
(7, 5, '2026-01-29 12:00:04', 2323223.00, 'padlan | fdf (Telp: 082272255012)', 'Selesai', 'Transfer Bank'),
(8, 5, '2026-01-29 12:07:21', 2323223.00, 'padlan | dfdsf (Telp: 082272255012)', 'Pending', 'Transfer Bank'),
(9, 5, '2026-01-29 12:55:18', 2323223.00, 'padlan | sfgfdfs (Telp: 082272255012)', 'Pending', 'Transfer Bank'),
(10, 5, '2026-01-30 18:18:46', 21000.00, 'padlan | BCCB (Telp: 082272255012)', 'Pending', 'Transfer Bank');

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `id_detail` int(11) NOT NULL,
  `id_order` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_at_purchase` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`id_detail`, `id_order`, `id_produk`, `jumlah`, `harga_at_purchase`, `subtotal`) VALUES
(5, 10, 38, 1, 21000.00, 21000.00);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `judul_buku` varchar(255) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `foto_buku` varchar(255) DEFAULT 'book_default.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kategori`, `judul_buku`, `penulis`, `penerbit`, `harga`, `stok`, `deskripsi`, `foto_buku`, `created_at`) VALUES
(8, 1, 'Di Tanah Lada', 'Ziggy Zezsyazeoviennazabrizkie', 'Grasindo', 78000.00, 44, 'Lengkapi koleksi bacaan Anda dengan novel fiksi &quot;Di Tanah Lada&quot; karya penulis berbakat Ziggy Zezsyazeoviennazabrizkie. Diterbitkan oleh Grasindo, buku setebal 244 halaman ini menawarkan narasi yang unik dan menyentuh, sangat cocok bagi Anda yang sedang mencari bacaan novel menarik untuk mengisi waktu luang. Dapatkan segera karya literasi ini dengan harga Rp 78.000,00 dan mulailah petualangan kata-kata yang tak terlupakan', '697b029d8684d.png', '2026-01-29 06:47:57'),
(9, 1, 'Petualangan Haikal Dan Pohon Tujuh Musim', 'Agim Sahrija Asa Yuda', 'Wattpad', 50000.00, 54, 'Di dunia yang mana setiap orang memiliki energi bernama aura, yang mana dipakai oleh banyak orang untuk melakukan hal ajaib dimulai dari mengendalikan api, hingga mensummon mahluk buas. Aku, seorang anak kecil yang tidak tau sejak kapan hasrat ini ada, hanya saja aku sangat berambisi menjadi yang terkuat dilevel dunia yang memakai aura ini lah.... untuk sementara ini...ya.. tentu banyak orang kuat yang perlu kubantai hingga tujuan gila itu tercapai..ya..... cerita ini menceritakan perjalananku, hmmm..... lebih tepatnya perjuanganku untuk mencapai ranah gila dari level dimana semua orang merasakannya hingga level yang mana semua orang ingin gapai.', '697b0447c1fa0.png', '2026-01-29 06:54:44'),
(10, 2, 'Pendidikan karakter', 'Eka Setiawati', 'Erlangga', 70000.00, 65, 'Dukung proses pembelajaran dan pengembangan diri dengan buku &quot;Pendidikan Karakter&quot; karya Eka Setiawati. Diterbitkan oleh Erlangga, buku ini merupakan referensi esensial bagi pendidik maupun orang tua dalam memahami nilai-nilai moral dan etika untuk diterapkan dalam kehidupan sehari-hari.', '697b0656a5775.png', '2026-01-29 07:03:50'),
(12, 2, 'Ensiklopedia Sejarah dunia', 'Hutton Webster', 'Erlangga', 100000.00, 41, 'Ensiklopedia Sejarah Duni diterbitkan oleh BIP (Kelompok Gramedia). Secara visual, sampul ini menampilkan sosok ksatria berbaju zirah perak yang gagah dengan latar belakang dramatis berwarna merah dan kobaran api. Buku ini dirancang sebagai referensi komprehensif yang dilengkapi dengan skema perjalanan waktu selama 12.000 tahun, lebih dari 100 peta dan ilustrasi, serta ratusan tautan ke situs web untuk memperdalam wawasan sejarah pembacanya.', '697b0873b5263.png', '2026-01-29 07:12:51'),
(13, 3, 'Puncak Ilmu Akhlak', 'Mhd. Rois Almaududy', 'Erlangga', 99000.00, 33, 'Puncak Ilmu adalah AkhlaK karya Mhd. Rois Almaududy. Desainnya terlihat modern dan menyejukkan, menampilkan ilustrasi seseorang yang sedang bersujud di depan siluet masjid, melambangkan kerendahan hati dan nilai spiritual. Di dalamnya terdapat kutipan yang menekankan bahwa orang berilmu yang menghiasi diri dengan adab dan akhlak adalah orang-orang yang mulia.', '697b0977d1059.png', '2026-01-29 07:17:11'),
(14, 3, 'Hiduplah Di Zona Waktu Mu', 'Wandri Wahyudi', 'Syalmahat Publishing', 70000.00, 55, 'Puncak Ilmu adalah Akhlak karya Mhd. Rois Almaududy, menampilkan ilustrasi seseorang yang bersujud dengan latar siluet masjid, menekankan bahwa nilai tertinggi seorang berilmu terletak pada adab dan kerendahan hatinya. Sementara itu, buku kedua bertajuk &quot;Hiduplah di Zona Waktumu!&quot; karya Wandri Wahyudi, menggambarkan seorang pria yang berlari di atas jam raksasa untuk menyampaikan pesan bahwa setiap orang memiliki lintasan dan waktu suksesnya masing-masing tanpa perlu membandingkan diri dengan orang lain.', '697b0a8a8e5b5.png', '2026-01-29 07:21:46'),
(15, 4, 'Si kancil', 'Gibran Ar-Rosyid', 'Griya Pustaka Utama', 44000.00, 100, 'Si Kancil Yang Cerdik karya Gibran Ar-Rosyid menyajikan ilustrasi fabel klasik antara kancil dan buaya di sungai yang bertujuan untuk membangun budi pekerti luhur melalui cerita yang lucu dan menarik bagi anak-anak.', '697b0b9017fcf.png', '2026-01-29 07:26:08'),
(16, 4, 'Kuda Laut Yang Sombong', 'Leni Aryani', 'Bintang Indonesia', 30000.00, 56, 'Kuda Laut Yang Sombong buku seri pengantar tidur yang diceritakan kembali oleh Leni Aryani ini menggunakan latar dunia bawah laut untuk memberikan pesan moral mengenai kerendahan hati kepada pembaca cilik', '697b0ca80b721.png', '2026-01-29 07:30:48'),
(17, 5, 'Kumpulan Do&#039;a dari al-Qur&#039;an dan as-Sunnah yang Shahih', 'Yazid bin Abdul Qadir Jawas', 'Media Tarbiyah', 180000.00, 59, 'Kumpulan Do&#039;a dari al-Qur&#039;an dan as-Sunnah yang Shahih Buku religi ini merupakan panduan doa sehari-hari yang bersumber dari dalil-dalil yang kuat (shahih), kini telah memasuki edisi cetakan ke-15', '697b0d605c972.png', '2026-01-29 07:33:52'),
(18, 5, 'The Holy Qur&#039;an: AL FATIH', 'Muh. farhan', 'Alfatih', 160000.00, 42, 'The Holy Qur&#039;an: AL FATIH Mushaf Al-Qur&#039;an ini dilengkapi dengan fitur tafsir per kata, kode tajwid, asbabun nuzul, serta panduan zikir pagi dan petang', '697b0e21db7cd.png', '2026-01-29 07:37:05'),
(19, 6, 'pulpen pilot', 'pilot', 'pilot', 5000.00, 50, 'Pena terbaik untuk pelajar', '697b0e87d4883.png', '2026-01-29 07:38:47'),
(20, 6, 'Pulpen nanotech', 'nanotech', 'nanotech', 7000.00, 30, 'Pulpen terbaik untuk pelajar', '697b0edbf21dc.png', '2026-01-29 07:40:11'),
(21, 7, 'Pensil Mars Lumograph', 'Mars Lumograph', 'Mars Lumograph', 5000.00, 25, 'Pensil berkualiatas dan sangat terbaik', '697b0f39c7fb7.png', '2026-01-29 07:41:45'),
(22, 7, 'Pensil deli', 'deli', 'deli', 6000.00, 40, 'Pensil berkualiatas dan sangat terbaik', '697b0f70e8397.png', '2026-01-29 07:42:40'),
(23, 9, 'Penggaris faber castell', 'faber castell', 'faber castell', 8000.00, 17, 'Hadirkan kesempurnaan dalam setiap garis dengan penggaris plastik transparan dari Faber-Castell, pilihan utama bagi pelajar, mahasiswa, hingga profesional. Dirancang dengan material berkualitas tinggi yang jernih dan tahan lama, penggaris ini memudahkan Anda melihat objek di bawahnya sehingga hasil pengukuran jauh lebih akurat. Dilengkapi dengan skala ganda (30 cm dan 12 inci) serta fitur grip khusus yang nyaman digenggam, penggaris ini memastikan stabilitas penuh tanpa slip saat Anda bekerja. Jangan kompromi dengan kualitas; pastikan setiap detail proyek Anda rapi dan presisi hanya dengan keunggulan teknologi alat tulis dari Faber-Castell.', '697c88bcc95e3.png', '2026-01-30 10:32:28'),
(24, 9, 'penggaris butterfly', 'butterfly', 'butterfly', 7000.00, 21, 'Jadikan kegiatan belajar dan bekerja lebih efisien dengan Penggaris Butterfly 30cm, sang ahli dalam presisi. Dikenal sebagai &quot;The Best Glass Ruler&quot;, penggaris ini menawarkan kejernihan material yang luar biasa, memudahkan Anda memantau setiap titik ukur dengan akurasi tinggi. Dengan desain yang kokoh namun tetap ramping, penggaris ini adalah pendamping setia bagi para pelajar dan profesional yang mendambakan kerapihan tanpa kompromi. Dikemas secara eksklusif dan telah teruji kualitasnya, Penggaris Butterfly memastikan setiap goresan tangan Anda berakhir dengan hasil yang sempurna dan profesional.', '697c891d6cd31.png', '2026-01-30 10:34:05'),
(25, 8, 'Penghapus joyko', 'joyko', 'joyko', 5000.00, 32, 'Ucapkan selamat tinggal pada bekas coretan yang mengganggu dengan Penghapus Joyko 526-B40BL. Didesain khusus sebagai Soft Eraser, penghapus ini bekerja dengan sangat lembut di atas kertas namun memiliki kekuatan untuk menghapus secara bersih tanpa meninggalkan noda (erase cleanly). Sangat cocok untuk penggunaan intensif di sekolah atau kantor, penghapus hitam yang ikonik ini memastikan dokumen dan gambar Anda tetap rapi serta bebas dari kerusakan permukaan kertas.', '697c8a4e26fa6.png', '2026-01-30 10:39:10'),
(26, 8, 'Penghapus Eraser ER-1709', 'Eraser', 'Eraser', 5000.00, 15, 'Untuk kebutuhan harian yang lebih intensif, Penghapus Eraser tipe ER-1709 adalah pilihan yang tepat. Penghapus ini dirancang dengan formula Non-Toxic, sehingga sangat aman digunakan oleh anak-anak di sekolah maupun di rumah. Efektif membersihkan coretan pensil dengan cepat, menjadikannya pelengkap wajib di dalam kotak pensil setiap siswa.', '697c8ab60b9b0.png', '2026-01-30 10:40:54'),
(27, 10, 'Buku Tulis Dunia Kampus', 'Dunia Kampus', 'Dunia Kampus', 10000.00, 22, 'Tingkatkan semangat belajar Anda dengan Buku Tulis Dunia Kampus. Menampilkan desain sampul &quot;High Class&quot; bermotif kotak-kotak merah yang ikonik dan elegan, buku ini dirancang khusus untuk kenyamanan menulis tingkat tinggi. Kertas bergaris kualitas premium di dalamnya memastikan setiap catatan kuliah atau ide penting Anda tersimpan dengan rapi dan profesional.', '697c8b263f9b0.png', '2026-01-30 10:42:46'),
(28, 10, 'Buku Tulis Deli', 'Deli', 'Deli', 10000.00, 45, 'Catat setiap ide dan pelajaran dengan Buku Tulis Deli. Menampilkan sampul dengan ilustrasi karakter kucing yang lucu dan suasana kafe yang menenangkan, buku ini membawa holiday mood langsung ke meja belajar Anda. Dengan kualitas kertas yang halus dan jilid yang rapi, buku Deli adalah pilihan sempurna bagi Anda yang menginginkan alat tulis yang fungsional sekaligus estetik.', '697c8d0a68e4f.png', '2026-01-30 10:50:50'),
(29, 15, 'V-Tec Prime Cotton Kanvas', 'V-Tec', 'V-Tec', 45000.00, 33, 'Ekspresikan bakat seni Anda di atas V-Tec Prime Cotton Canvas. Kanvas berkualitas tinggi ini dirancang khusus untuk berbagai jenis media, mulai dari cat minyak (oil), akrilik, hingga gouache. Dengan tekstur permukaan yang optimal, setiap sapuan kuas Anda akan melekat sempurna, menjadikan karya lukis tampil lebih hidup dan profesional.', '697c8d96a6ff7.png', '2026-01-30 10:53:10'),
(30, 15, 'Giorgione Acrylic Pad', 'Giorgione', 'Giorgione', 50000.00, 50, 'Bawa studio lukis Anda ke mana saja dengan Giorgione Acrylic Pad. Kertas lukis berkualitas premium dengan berat 200 GSM ini dirancang khusus bebas asam (acid free) dan sudah dilapisi acrylic gesso, sehingga siap digunakan kapan pun inspirasi datang. Tersedia dalam berbagai ukuran seperti A3 dan A5, pad ini sangat ideal untuk cat akrilik maupun minyak, memberikan hasil akhir yang kaya warna dan tahan lama.', '697c8df711d8d.png', '2026-01-30 10:54:47'),
(31, 14, 'Snowman Permanent Marker AG 12', 'Snowman', 'Snowman', 9000.00, 11, 'Andalan untuk menandai di berbagai material dengan tinta hitam yang pekat. Keunggulannya adalah fitur easy to refill, memudahkan Anda mengisi ulang tinta agar spidol selalu siap digunakan kapan saja.', '697c8e567c0a5.png', '2026-01-30 10:56:22'),
(32, 14, 'Artline 70 High Performance', 'Artline', 'Artline', 8000.00, 22, 'Spidol permanen berperforma tinggi dengan ujung fiber tip 1.5 mm yang presisi. Tintanya cepat kering (instant drying), tahan air (waterproof), dan aman karena bebas dari zat Xylene. Tersedia dalam berbagai warna cerah seperti hitam, biru, merah, dan hijau untuk segala kebutuhan Anda', '697c8e9cb54ed.png', '2026-01-30 10:57:32'),
(33, 13, 'Lyra Giotto Fine Art Brushes', 'Lyra', 'Lyra', 15000.00, 14, 'Hadirkan presisi tinggi dengan kuas legendaris dari Jerman. Dibuat dengan bulu synthetic taklon yang lembut namun elastis, kuas round tip ini tersedia dalam berbagai ukuran (0–12) untuk memenuhi kebutuhan detail halus hingga sapuan garis yang dinamis', '697c8ef208709.png', '2026-01-30 10:58:58'),
(34, 13, 'V-Tec Brushes', 'V-Tec', 'V-Tec', 21000.00, 32, 'Solusi ideal untuk teknik wash atau menutupi area luas. Kuas model flat dengan gagang kayu yang ergonomis ini tersedia dalam ukuran lebar 1 hingga 5, memberikan distribusi warna yang merata pada kanvas Anda', '697c8f4840f87.png', '2026-01-30 11:00:24'),
(35, 12, 'Sakura Koi Water Colors', 'Sakura Koi', 'Sakura Koi', 55000.00, 55, 'Eksplorasi kreativitas tanpa batas dengan Sakura Koi Water Colors Pocket Field Sketch Box. Tersedia dalam berbagai pilihan set mulai dari 12, 18, 24, hingga 30 warna, cat air ini dirancang khusus untuk seniman yang aktif bepergian. Setiap set sudah dilengkapi dengan water brush yang praktis, memungkinkan Anda melukis di mana saja dengan hasil warna yang cerah dan mudah dicampur.', '697c8fd1bbf0f.png', '2026-01-30 11:02:41'),
(36, 12, 'Joyko Titi Water Colors', 'Joyko', 'Joyko', 65000.00, 43, 'Untuk hasil karya yang hidup, Joyko Titi Water Colors adalah pilihan yang sempurna dengan 12 warna yang menggunakan pigmen berkualitas tinggi. Cat air ini menghasilkan warna yang bright &amp; vivid, serta diformulasikan secara Non-Toxic (tidak beracun), sehingga sangat aman digunakan baik oleh anak-anak maupun pelajar yang baru memulai hobi melukis.', '697c901ec7972.png', '2026-01-30 11:03:58'),
(37, 11, 'Pensil Gambar deli nuevo', 'nuevo', 'nuevo', 21000.00, 33, 'Wujudkan sketsa impian Anda dengan presisi maksimal menggunakan Pensil Gambar Deli Nuevo. Dirancang untuk memenuhi kebutuhan seniman dari berbagai level, pensil ini menawarkan grafit berkualitas tinggi yang meluncur mulus di atas kertas, memberikan gradasi warna hitam yang konsisten dan kaya. Dengan bodi pensil yang ergonomis dan material kayu pilihan, Deli Nuevo memastikan pengalaman menggambar yang nyaman dan tidak mudah lelah, menjadikannya pilihan utama untuk arsiran detail maupun sketsa kasar yang ekspresif', '697c90f11a44a.png', '2026-01-30 11:07:29'),
(38, 11, 'Staedtler Mars Lumograph 100', 'Staedtler Mars Lumograph', 'Staedtler Mars Lumograph', 21000.00, 20, 'Sempurnakan teknik menggambar Anda dengan pilihan pensil terbaik dunia. Staedtler Mars Lumograph 100 adalah standar emas bagi seniman dan pelajar, menawarkan inti grafit yang sangat stabil dan tahan patah untuk hasil ujian maupun karya seni yang presisi. Untuk variasi yang lebih luas, Pensil Gambar Deli hadir dengan berbagai tingkat kehitaman yang konsisten, memungkinkan Anda menciptakan gradasi yang halus dan detail arsir yang dramatis dengan kenyamanan maksimal di tangan.', '697c9130c1585.png', '2026-01-30 11:08:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.png',
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `telepon`, `alamat`, `foto_profil`, `role`, `created_at`) VALUES
(3, 'Administrator Toko', 'admin@toko.com', 'admin123', NULL, NULL, 'default.png', 'admin', '2026-01-29 01:08:34'),
(4, 'Pelanggan Baru', 'user@gmail.com', 'user123', NULL, NULL, 'default.png', 'user', '2026-01-29 01:08:34'),
(5, 'padlan', 'padlanhr51@gmail.com', '$2y$10$SsOw9hVqWawQEln3gXCw0uDmcVkvPrFDAZby6rKXo0pMtFjl/EPJm', '082272255012', NULL, 'default.png', 'user', '2026-01-29 01:48:50'),
(6, 'Admin Garamedia', 'admin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08123456789', NULL, 'default.png', 'admin', '2026-01-29 01:55:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_order` (`id_order`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_detail`
--
ALTER TABLE `order_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD CONSTRAINT `order_detail_ibfk_1` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_detail_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
