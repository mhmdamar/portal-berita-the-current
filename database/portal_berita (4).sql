-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Des 2026 pada 06.30
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portal_berita`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('draft','pending','published') NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `articles`
--

INSERT INTO `articles` (`id`, `user_id`, `category_id`, `title`, `slug`, `content`, `image`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(6, 3, 2, 'Dokter Ungkap Dampak Diplopia yang Disebut Jadi Alasan Marc Marquez Pensiun', 'dokter-ungkap-dampak-diplopia-yang-disebut-jadi-alasan-marc-marquez-pensiun-gzy8ms', '<p><span style=\"background-color:rgb(255,255,255);color:rgb(0,0,0);\">Jakarta - Marc Marquez memutuskan pensiun sebagai pembalap usai juara dunia MotoGP 2026. Alasan pensiun mendadak ini karena The Baby Alien mengidap diplopia atau penglihatan ganda.</span></p>\r\n\r\n<p><span style=\"background-color:rgb(255,255,255);color:rgb(0,0,0);\">Dikutip dari media lokal Spanyol, Motosan, dokter spesialis mata Vicente Martin mengatakan bahwa diplopia ini sangat mengganggu aktivitas seseorang, terlebih bagi seorang pembalap elit seperti Marquez.</span></p>\r\n\r\n<p><span style=\"background-color:rgb(255,255,255);color:rgb(0,0,0);\">\"Dia melihat satu gambar di atas gambar lainnya, dan satu-satunya cara untuk menghindari penglihatan ganda adalah dengan menutup salah satu matanya,\" katanya.</span></p>\r\n\r\n<p><span style=\"background-color:rgb(255,255,255);color:rgb(0,0,0);\">\"Jika Marc menutup salah satu matanya, dia akan kehilangan bidang pandang, dan akan sangat berbahaya baginya untuk mengendarai sepeda motor,\" sambungnya.</span></p>\r\n\r\n<p><span style=\"background-color:rgb(255,255,255);color:rgb(0,0,0);\">Sebagai informasi, diplopia ini didapat Marquez padan tahun 2011 ketika dirinya berlomba di Moto2. Saat itu, ia mengalami kecelakaan dan akibatnya adalah kelumpuhan saraf kranial keempat di sisi kanan, sehingga memengaruhi otot oblik superior kanan.</span></p>\r\n\r\n<p><span style=\"background-color:rgb(255,255,255);color:rgb(0,0,0);\">Ia menjalani operasi pada tanggal 16 Januari 2012 dengan dr Bernat Sanchez Dalmau, agar siap untuk memulai musim. Dari sinilah mimpi buruk The Baby Alien dimulai.</span></p>\r\n\r\n<p><span style=\"background-color:rgb(255,255,255);color:rgb(0,0,0);\">Marquez mengira mungkin diplopia itu tidak pernah terjadi lagi. Akan tetapi, 10 tahun setelah insiden di Malaysia, Marquez mengalami kondisi serupa setelah terjatuh dan mengalami benturan ringan di kepala dalam latihan di offroad pada 2021. Itu jadi diplopia pertama setelah 2011.</span></p>\r\n\r\n<p><span style=\"background-color:rgb(255,255,255);color:rgb(0,0,0);\">\"Trauma berulang dapat merusak saraf tersebut dan menyebabkan episode diplopia lebih lanjut,\" kata dr Martin.</span></p>', 'articles/j7Dq4GNBpbRJbzTmctSF8gyVVubAbPaer6LtB42N.jpg', 'published', '2026-12-04 07:45:45', '2026-12-04 07:44:40', '2026-12-04 07:45:45'),
(7, 3, 3, 'Komdigi Tegur Google soal Kurs Dolar AS Rp 18.800, Akan Disanksi Jika Terulang', 'komdigi-tegur-google-soal-kurs-dolar-as-rp-18800-akan-disanksi-jika-terulang-baca-artikel-detikfinance-komdigi-tegur-google-soal-kurs-dolar-as-rp-18800-akan-disanksi-jika-terulang-selengkapnya-httpsfinancedetikcombursa-dan-valasd-8783547ko-nc8iug', '<p>Jakarta&nbsp;-&nbsp;Kementerian&nbsp;Komunikasi&nbsp;dan&nbsp;Digital&nbsp;(KOMDIGI)&nbsp;meminta&nbsp;Google&nbsp;segera&nbsp;memperbaiki&nbsp;sistemnya&nbsp;menyusul&nbsp;munculnya&nbsp;kesalahan&nbsp;tampilan&nbsp;(glitch)&nbsp;nilai&nbsp;tukar&nbsp;rupiah&nbsp;terhadap&nbsp;dolar&nbsp;Amerika&nbsp;Serikat&nbsp;(AS)&nbsp;sempat&nbsp;menyentuh&nbsp;angka&nbsp;Rp&nbsp;18.000.&nbsp;Kurs&nbsp;rupiah&nbsp;di&nbsp;level&nbsp;RP&nbsp;18.000&nbsp;per&nbsp;dolar&nbsp;AS&nbsp;sempat&nbsp;heboh&nbsp;di&nbsp;media&nbsp;sosial.</p><p>Wakil&nbsp;Menteri&nbsp;Komunikasi&nbsp;dan&nbsp;Digital&nbsp;(Wamenkomdigi)&nbsp;Angga&nbsp;Raka&nbsp;Prabowo&nbsp;mengatakan&nbsp;pihaknya&nbsp;sudah&nbsp;berkomunikasi&nbsp;langsung&nbsp;dengan&nbsp;pihak&nbsp;Google&nbsp;Indonesia&nbsp;pada&nbsp;Jumat&nbsp;pagi&nbsp;terkait&nbsp;persoalan&nbsp;tersebut.</p><p></p><p>&quot;Terhadap&nbsp;platform&nbsp;kita&nbsp;juga&nbsp;sampaikan&nbsp;minta&nbsp;tolong&nbsp;terhadap&nbsp;glitch&nbsp;yang&nbsp;ada&nbsp;ini&nbsp;menjadi&nbsp;koreksi.&nbsp;Sudah&nbsp;berulang&nbsp;kali&nbsp;masalahnya,&quot;&nbsp;ujar&nbsp;Angga&nbsp;Raka&nbsp;saat&nbsp;ditemui&nbsp;di&nbsp;Gandaria&nbsp;City&nbsp;Mall,&nbsp;Jakarta&nbsp;Selatan,&nbsp;Jumat&nbsp;(4/12/2026).</p><p></p><p>Jakarta&nbsp;-&nbsp;Kementerian&nbsp;Komunikasi&nbsp;dan&nbsp;Digital&nbsp;(Komdigi)&nbsp;meminta&nbsp;Google&nbsp;segera&nbsp;memperbaiki&nbsp;sistemnya&nbsp;menyusul&nbsp;munculnya&nbsp;kesalahan&nbsp;tampilan&nbsp;(glitch)&nbsp;nilai&nbsp;tukar&nbsp;rupiah&nbsp;terhadap&nbsp;dolar&nbsp;Amerika&nbsp;Serikat&nbsp;(AS)&nbsp;sempat&nbsp;menyentuh&nbsp;angka&nbsp;Rp&nbsp;18.800.&nbsp;Kurs&nbsp;rupiah&nbsp;di&nbsp;level&nbsp;Rp&nbsp;18.800&nbsp;per&nbsp;dolar&nbsp;AS&nbsp;sempat&nbsp;heboh&nbsp;di&nbsp;media&nbsp;sosial.</p><p>Wakil&nbsp;Menteri&nbsp;Komunikasi&nbsp;dan&nbsp;Digital&nbsp;(Wamenkomdigi)&nbsp;Angga&nbsp;Raka&nbsp;Prabowo&nbsp;mengatakan&nbsp;pihaknya&nbsp;sudah&nbsp;berkomunikasi&nbsp;langsung&nbsp;dengan&nbsp;pihak&nbsp;Google&nbsp;Indonesia&nbsp;pada&nbsp;Jumat&nbsp;pagi&nbsp;terkait&nbsp;persoalan&nbsp;tersebut.</p><p></p><p>&quot;Terhadap&nbsp;platform&nbsp;kita&nbsp;juga&nbsp;sampaikan&nbsp;minta&nbsp;tolong&nbsp;terhadap&nbsp;glitch&nbsp;yang&nbsp;ada&nbsp;ini&nbsp;menjadi&nbsp;koreksi.&nbsp;Sudah&nbsp;berulang&nbsp;kali&nbsp;masalahnya,&quot;&nbsp;ujar&nbsp;Angga&nbsp;Raka&nbsp;saat&nbsp;ditemui&nbsp;di&nbsp;Gandaria&nbsp;City&nbsp;Mall,&nbsp;Jakarta&nbsp;Selatan,&nbsp;Jumat&nbsp;(4/12/2026).</p><p></p><p>Saat&nbsp;ditanya&nbsp;mengenai&nbsp;indikasi&nbsp;pengenaan&nbsp;sanksi&nbsp;pada&nbsp;kesalahan&nbsp;di&nbsp;persoalan&nbsp;ini,&nbsp;Angga&nbsp;Raka&nbsp;hanya&nbsp;menuntut&nbsp;pihak&nbsp;Google&nbsp;untuk&nbsp;memperbaiki&nbsp;sistem.&nbsp;Ia&nbsp;optimistis&nbsp;perusahaan&nbsp;teknologi&nbsp;tersebut&nbsp;dapat&nbsp;mengatasinya.</p><p></p><p>&quot;Ini&nbsp;kan&nbsp;sistem&nbsp;ya,&nbsp;sebuah&nbsp;sistem&nbsp;itu&nbsp;kadang-kadang,&nbsp;ya&nbsp;namanya&nbsp;sistem.&nbsp;Kita&nbsp;memang&nbsp;menuntut&nbsp;perbaikan&nbsp;sistem&nbsp;di&nbsp;dalam&nbsp;engine-nya&nbsp;teman-teman&nbsp;di&nbsp;Google&nbsp;dan&nbsp;saya&nbsp;berkeyakinan&nbsp;perusahaan&nbsp;sekelas&nbsp;Google&nbsp;harusnya&nbsp;bisa,&nbsp;harusnya&nbsp;mampu,&quot;&nbsp;tegasnya.</p><p></p><p>Di&nbsp;sisi&nbsp;lain,&nbsp;Angga&nbsp;turut&nbsp;mengingatkan&nbsp;masyarakat&nbsp;agar&nbsp;lebih&nbsp;bijak&nbsp;dan&nbsp;tidak&nbsp;menelan&nbsp;mentah-mentah&nbsp;informasi&nbsp;yang&nbsp;muncul&nbsp;di&nbsp;mesin&nbsp;pencari.&nbsp;Ia&nbsp;meminta&nbsp;publik&nbsp;membiasakan&nbsp;diri&nbsp;melakukan&nbsp;pengecekan&nbsp;ulang&nbsp;(cross-check)&nbsp;sebelum&nbsp;menangkap&nbsp;layar&nbsp;(capture)&nbsp;dan&nbsp;menyebarkannya&nbsp;ke&nbsp;media&nbsp;sosial.</p><p></p><p>Penjelasan&nbsp;Bank&nbsp;Indonesia</p><p>Terpisah,&nbsp;Bank&nbsp;Indonesia&nbsp;(BI)&nbsp;memastikan&nbsp;informasi&nbsp;yang&nbsp;menyebut&nbsp;rupiah&nbsp;menyentuh&nbsp;level&nbsp;Rp&nbsp;18.800&nbsp;per&nbsp;dolar&nbsp;AS&nbsp;pada&nbsp;Jumat&nbsp;pagi&nbsp;tidak&nbsp;benar.&nbsp;Kepala&nbsp;Departemen&nbsp;Pengelolaan&nbsp;Moneter&nbsp;dan&nbsp;Aset&nbsp;Sekuritas&nbsp;BI&nbsp;Erwin&nbsp;Gunawan&nbsp;Hutapea&nbsp;menegaskan&nbsp;pergerakan&nbsp;nilai&nbsp;tukar&nbsp;rupiah&nbsp;masih&nbsp;berada&nbsp;di&nbsp;kisaran&nbsp;Rp&nbsp;18.400-an.</p><p></p><p>&quot;Perlu&nbsp;ditambahkan&nbsp;bahwa&nbsp;hari&nbsp;Jumat&nbsp;pagi&nbsp;ini&nbsp;tgl&nbsp;4&nbsp;Des&nbsp;2026,&nbsp;level&nbsp;rupiah&nbsp;terhadap&nbsp;USD&nbsp;masih&nbsp;berada&nbsp;pada&nbsp;level&nbsp;yg&nbsp;relatif&nbsp;sama&nbsp;dengan&nbsp;penutupan&nbsp;kemarin&nbsp;yaitu&nbsp;Rp&nbsp;18.400an&nbsp;per&nbsp;USD,&nbsp;bukan&nbsp;di&nbsp;level&nbsp;Rp&nbsp;18.800an&nbsp;sebagaimana&nbsp;yg&nbsp;sempat&nbsp;beredar&nbsp;informasinya&nbsp;pada&nbsp;Jumat&nbsp;pagi&nbsp;ini,&quot;&nbsp;ujar&nbsp;Erwin&nbsp;dalam&nbsp;keterangannya.</p><p></p><p>Erwin&nbsp;memaparkan,&nbsp;pada&nbsp;penutupan&nbsp;perdagangan&nbsp;Kamis&nbsp;(3/12/2026),&nbsp;rupiah&nbsp;ditutup&nbsp;pada&nbsp;level&nbsp;Rp&nbsp;18.405&nbsp;per&nbsp;dolar&nbsp;AS&nbsp;atau&nbsp;melemah&nbsp;sebesar&nbsp;0,08%.&nbsp;Pelemahan&nbsp;tersebut&nbsp;dinilai&nbsp;masih&nbsp;lebih&nbsp;baik&nbsp;dibandingkan&nbsp;mata&nbsp;uang&nbsp;regional&nbsp;lainnya&nbsp;seperti&nbsp;Peso&nbsp;Filipina&nbsp;yang&nbsp;terdepresiasi&nbsp;0,33%&nbsp;dan&nbsp;Dong&nbsp;Vietnam&nbsp;sebesar&nbsp;0,36%.</p><p></p><p>Menurutnya,&nbsp;penguatan&nbsp;indeks&nbsp;dolar&nbsp;AS&nbsp;(DXY)&nbsp;saat&nbsp;ini&nbsp;dipicu&nbsp;sentimen&nbsp;risk-off&nbsp;global&nbsp;serta&nbsp;ekspektasi&nbsp;kenaikan&nbsp;suku&nbsp;bunga&nbsp;AS&nbsp;menyusul&nbsp;data&nbsp;ekonomi&nbsp;AS&nbsp;yang&nbsp;solid&nbsp;dan&nbsp;inflasi&nbsp;yang&nbsp;persisten.</p><p></p><p>Meski&nbsp;demikian,&nbsp;kinerja&nbsp;rupiah&nbsp;tetap&nbsp;terjaga&nbsp;berkat&nbsp;derasnya&nbsp;aliran&nbsp;masuk&nbsp;modal&nbsp;asing&nbsp;pada&nbsp;instrumen&nbsp;Surat&nbsp;Berharga&nbsp;Negara&nbsp;(SBN)&nbsp;dan&nbsp;Sekuritas&nbsp;Rupiah&nbsp;Bank&nbsp;Indonesia&nbsp;(SRBI),&nbsp;serta&nbsp;langkah&nbsp;intervensi&nbsp;BI&nbsp;secara&nbsp;terintegrasi&nbsp;di&nbsp;pasar&nbsp;offshore&nbsp;maupun&nbsp;domestik.</p><p></p><p>&quot;Upaya&nbsp;stabilisasi&nbsp;nilai&nbsp;tukar&nbsp;dengan&nbsp;intervensi&nbsp;dilakukan&nbsp;secara&nbsp;terintegrasi&nbsp;melalui&nbsp;transaksi&nbsp;NDF&nbsp;di&nbsp;pasar&nbsp;offshore,&nbsp;transaksi&nbsp;spot&nbsp;dan&nbsp;DNDF&nbsp;di&nbsp;pasar&nbsp;domestik,&nbsp;serta&nbsp;transaksi&nbsp;SBN&nbsp;di&nbsp;pasar&nbsp;sekunder,&nbsp;dengan&nbsp;terus&nbsp;memastikan&nbsp;kecukupan&nbsp;valas&nbsp;perbankan,&quot;&nbsp;beber&nbsp;Erwin.</p>', 'articles/ZZ0hR18supYBimaMprfmKw73hLm5FOl7PyhL0PmD.jpg', 'published', '2026-12-04 08:06:06', '2026-12-04 08:05:24', '2026-12-06 18:41:39'),
(8, 3, 4, 'Guardiola Tak Bisa Bayangkan Andai Messi Tanpa Ronaldo dan Sebaliknya', 'guardiola-tak-bisa-bayangkan-andai-messi-tanpa-ronaldo-dan-sebaliknya-e4mdqd', '<p><strong>Jakarta - Pep Guardiola </strong>menikmati rivalitas <strong>Lionel Messi </strong>dan <strong>Cristiano Ronaldo</strong>. <span style=\"color:rgb(0,0,0);\">Keduanya saling melengkapi untuk terus bersaing jadi yang terbaik.</span></p>\r\n\r\n<p><span style=\"color:rgb(0,0,0);\">Hal itu Pep Guardiola ungkapkan di Romario TV. Legenda sepakbola Brasil, Romario berbincang banyak dengan Guardiola soal segala hal tentang sepakbola.</span></p>\r\n\r\n<p><span style=\"color:rgb(0,0,0);\">Pertanyaan soal Lionel Messi dan Cristiano Ronaldo pun tiba. Pep Guardiola mengaku, dirinya menikmati rivalitas superstar sepakbola itu!</span></p>\r\n\r\n<p><span style=\"color:rgb(0,0,0);\">\"Saya pikir mereka berdua sangat banyak saling membantu satu sama lain. Kalau Messi tidak punya Cristiano, atau Cristiano tidak punya Messi, karier mereka kemungkinan akan lebih pendek,\" ungkapnya.</span></p>\r\n\r\n<p><span style=\"color:rgb(0,0,0);\">\"Mereka selalu melihat satu sama lain di kaca spion, melihat apa yang dilakukan yang lain, dan itu membuat mereka berpikir \'saya mau lebih baik dari dia, saya mau menang lebih banyak dari dia\',\" sambungnya.</span></p>\r\n\r\n<p><strong>Pep Guardiola </strong>pernah melatih <strong>Lionel Messi</strong> <span style=\"color:rgb(0,0,0);\">di Barcelona pada 2008-2012. Keduanya menangkan 14 trofi. </span><strong>Cristiano Ronaldo </strong><span style=\"color:rgb(0,0,0);\">selalu jadi lawan bagi tim-timnya Guardiola.</span></p>\r\n\r\n<p><span style=\"color:rgb(0,0,0);\">Guardiola tidak mau ikutan dalam perdebatan siapa paling hebat, Messi atau Ronaldo. Guardiola angkat topi buat keduanya.</span></p>\r\n\r\n<p><span style=\"color:rgb(0,0,0);\">Malah, eks manajer Man City itu menilai akan sulit mencari penerus rivalitas bak Messi vs Ronaldo. Sebab level keduanya, begitu tinggi dan konsisten selama 15-20 tahun terakhir!</span></p>\r\n\r\n<p><span style=\"color:rgb(0,0,0);\">\"Tidak ada. Ada banyak pemain bagus tapi saya tidak melihat ada yang mencapai level itu (levelnya Messi dan Ronaldo-red),\" tutupnya.</span></p>', 'articles/8BEdigo52zQNDQxjwiOGcuXN8cNAnNaF1p6xNX79.jpg', 'published', '2026-12-05 01:07:15', '2026-12-05 00:55:54', '2026-12-05 01:07:15'),
(9, 3, 5, 'Inilah Roster Lengkap Paper Rex untuk Hadapi VCT 2027!', 'inilah-roster-lengkap-paper-rex-untuk-hadapi-vct-2027-hnywzt', '<p>Paper Rex memperkenalkan susunan pemainnya untuk menghadapi musim VCT 2027.</p>\r\n\r\n<p>Kehadiran Papaphat “Primmie” Sriprapha dan kembalinya Patrick “PatMen” Mendoza melengkapi tim yang tetap diperkuat f0rsakeN, something, serta invy.</p>\r\n\r\n<p>Pengumuman bergabungnya Primmie pada 19 November 2026 menjadi bagian dari perubahan besar PRX menjelang musim baru.</p>\r\n\r\n<p>Organisasi asal Singapura tersebut sebelumnya telah berpisah dengan dua pemain lamanya, Jinggg dan d4v41.</p>\r\n\r\n<p>Dengan kombinasi ini, PRX membawa wajah baru sekaligus pemain yang sudah mengenal permainan tim. Berikut susunan lengkap lima pemain mereka.</p>\r\n\r\n<p>Primmie dan PatMen mengisi tempat yang ditinggalkan Jinggg serta d4v41.</p>\r\n\r\n<p>Keduanya akan bergabung dengan tiga pemain yang dipertahankan untuk melanjutkan persaingan di VCT Pacific.</p>\r\n\r\n<p>Masuknya Primmie menambah pilihan PRX dalam menyusun permainan.</p>\r\n\r\n<p>Pemain Thailand tersebut dikenal sebagai <em>duelist</em> dan sebelumnya membela TALON serta FULL SENSE.</p>\r\n\r\n<p>Sementara itu, PatMen kembali ke organisasi yang pernah dibelanya pada 2025.</p>\r\n\r\n<p>Kehadirannya memberi PRX pemain yang sudah memiliki pengalaman bersama tim, sehingga pergantian dua anggota tidak sepenuhnya dimulai dari hubungan baru.</p>\r\n\r\n<p>f0rsakeN tetap menjadi bagian dari susunan tersebut bersama something dan invy.</p>\r\n\r\n<p>Primmie Datang, PatMen Kembali Membela PRX</p>\r\n\r\n<p>Bagi Primmie, kepindahan ini membuka kesempatan membangun hasil bersama tim yang sudah memiliki pengalaman menjuarai turnamen internasional.</p>\r\n\r\n<p>Ia mulai tampil bersama TALON pada VCT Pacific Stage 2 2024 dan mengikuti Champions pada tahun yang sama.</p>\r\n\r\n<p>Pada musim 2026, Primmie juga tampil di Masters London bersama FULL SENSE.</p>\r\n\r\n<p>Namun, kedua perjalanan internasional tersebut berakhir tanpa kemenangan <em>series</em>.</p>\r\n\r\n<p>Kini, ia bergabung dengan PRX yang ingin memperbaiki pencapaiannya setelah finis di peringkat ketujuh–kedelapan Champions 2026.</p>\r\n\r\n<p>Pergantian pemain menjadi bagian dari persiapan mereka menghadapi tantangan musim berikutnya.</p>\r\n\r\n<p>PatMen membawa hubungan yang lebih dekat dengan sejarah keberhasilan tim.</p>\r\n\r\n<p>Ia merupakan bagian dari Paper Rex ketika menjuarai Masters Toronto 2025, sebelum organisasi mengumumkan perpisahan dengannya pada akhir tahun tersebut.</p>\r\n\r\n<p>Kembalinya PatMen dan masuknya Primmie membuat PRX memiliki kombinasi menarik untuk dirangkai.</p>\r\n\r\n<p>Tantangannya sekarang adalah membangun pembagian tugas dan komunikasi agar kemampuan kelima pemain bisa menghasilkan permainan yang padu.</p>\r\n\r\n<p>Bagi penggemar PRX, musim 2027 akan menjadi awal untuk melihat bagaimana susunan baru ini membawa tim kembali bersaing memperebutkan gelar.</p>\r\n\r\n', 'articles/fjdXpwNiTPxljKp1PdJd6fELMQ9dkq4zd0k5poUk.png', 'published', '2026-12-05 01:07:10', '2026-12-05 01:00:15', '2026-12-05 01:07:10'),
(10, 3, 8, 'Sinopsis Sunshine through the Rain, Rival Akademis Jadi Cinta', 'sinopsis-sunshine-through-the-rain-rival-akademis-jadi-cinta-vls2ku', '<p>Jakarta - Sunshine through the Rain jadi drama modern China terbaru Dong Sicheng alias Winwin setelah membintangi costume drama A Splendid Match dan Perfect Match beberapa waktu terakhir. Ia kini beradu akting dengan Yang Chaoyue.</p>\r\n\r\n<p>Drama itu menceritakan kehidupan dua mahasiswa yang awalnya saling bersaing sengit, tapi akhirnya saling menyembuhkan satu sama lain saat menghadapi beban hidup yang berat dan luka batin di masa lalu.</p>\r\n\r\n<p>Berikut sinopsis Sunshine through the Rain.</p>\r\n\r\n<p>Kisah ini berpusat pada dinamika kehidupan Zheng Yu (Yang Chaoyue), mahasiswi biologi di Universitas Qingyi yang dikenal keras kepala sekaligus pekerja keras. Di balik ambisi akademisnya, ia harus memikul beban kemiskinan keluarga yang terlampau pelik.</p>\r\n\r\n<p>Zheng Yu hidup dalam bayang-bayang lilitan utang dan tanggung jawab besar untuk melunasi seluruh biaya perawatan medis serta obat-obatan ibunya.</p>\r\n\r\n<p>Demi bisa bertahan hidup dan melanjutkan studinya, ia terpaksa bertarung mati-matian memperebutkan beasiswa utama di kampus.</p>\r\n\r\n<p>Namun, rutinitas perjuangan Zheng Yu mendadak berantakan menyusul kembalinya Chen Yanzhou (Winwin), mahasiswa genius yang cuti kuliah satu tahun akibat jatuh sakit, sekaligus tenggelam dalam trauma emosional menyusul kematian kakak laki-lakinya.</p>\r\n\r\n<p>Tanpa butuh waktu lama, kembalinya Yanzhou ke kampus langsung memanaskan persaingan. Ia dengan mudah merebut takhta akademis tertinggi yang selama ini mati-matian dipertahankan Zheng Yu demi mengamankan beasiswanya.</p>\r\n\r\n<p>Kondisi tersebut memicu rivalitas yang cukup tegang di antara keduanya. Ironisnya, situasi di lapangan justru kerap kali memaksa mereka untuk berkolaborasi dalam berbagai proyek akademis maupun saat mengemban tugas di laboratorium kampus.</p>\r\n\r\n<p>Intensitas pertemuan yang tinggi inilah yang perlahan mengikis tembok ego masing-masing. Seiring berjalannya waktu, keduanya mulai menyadari beban penderitaan dan duka tersembunyi di balik sikap dingin mereka dari luar.</p>\r\n\r\n<p>Zheng Yu yang kelelahan dihantam impitan ekonomi perlahan menemukan tempat bersandar, sementara Yanzhou yang menarik diri dari pergaulan kembali menemukan secercah cahaya kehidupan.</p>\r\n\r\n<p>Hubungan mereka akhirnya berevolusi dari sekadar musuh akademis menjadi sumber kekuatan yang saling mendukung, menyembuhkan trauma, hingga menumbuhkan benih-benih asmara di tengah upaya mereka menghadapi badai kehidupan bersama-sama.</p>\r\n\r\n<p>Sunshine through the Rain memiliki 24 episode yang tayang mulai 6 November 2026 di Mango TV dan Netflix.</p>', 'articles/UaFWKSA14mEFJnScTFSkXsqsmP1DFR4tp21nVn0r.jpg', 'published', '2026-12-05 01:07:05', '2026-12-05 01:06:19', '2026-12-05 01:07:05'),
(11, 3, 8, 'Bisakah MU Menang Melawan 11 Bebek Kampung?', 'bisakah-mu-menang-melawan-11-bebek-kampung-nia5x7', '<p><strong>Sebelas ekor bebek kampung menjadi pusat perhatian dalam sebuah video animasi pertandingan sepak bola yang beredar di TikTok. Kehadiran mereka di lapangan menciptakan kejadian lucu sekaligus mengejutkan setelah bola yang bergulir justru berakhir menjadi gol.</strong></p>\r\n\r\n<p>Sebuah video animasi sepak bola yang diunggah melalui akun TikTok @ruangmotionofficial menampilkan kejadian unik ketika sekelompok bebek kampung memasuki lapangan pertandingan. Video tersebut memperlihatkan bagaimana situasi pertandingan berubah menjadi tidak terduga akibat kehadiran hewan-hewan tersebut.</p>\r\n\r\n<p>Kejadian bermula ketika pertandingan sepak bola sedang berlangsung. Seekor bebek terlihat berada di dekat bola, hingga bola tanpa sengaja terdorong. Situasi semakin menarik ketika sebelas bebek kampung memasuki area lapangan dan bergerak menuju tribun.</p>\r\n\r\n<p>Dalam video tersebut, pertandingan sempat dihentikan ketika para pemain dan pelatih menyadari adanya gangguan di lapangan. Bahkan, ditampilkan pula adegan pemeriksaan VAR yang menambah unsur komedi dalam cerita.</p>\r\n\r\n<p>Situasi semakin mengejutkan ketika bola kembali bergulir menuju gawang. Penjaga gawang berusaha mengantisipasi pergerakan bola, tetapi bola akhirnya masuk ke gawang.</p>\r\n\r\n<p>Layar dalam animasi kemudian menampilkan tulisan \"GOL SAH\" pada menit ke-11, seolah-olah keputusan tersebut telah disahkan melalui pemeriksaan pertandingan.</p>\r\n\r\n<p>Tidak berhenti sampai di situ, cerita berlanjut dengan memperlihatkan para bebek yang kembali ke area persawahan. Mereka digambarkan seperti sebuah tim sepak bola yang baru saja meraih kemenangan.</p>\r\n\r\n<p>Video animasi ini menghadirkan hiburan dengan memadukan suasana pertandingan sepak bola, teknologi VAR, serta tingkah lucu bebek kampung. Cerita yang tidak biasa tersebut menjadi daya tarik utama dari video.</p>\r\n\r\n<p><strong>Perlu diketahui, peristiwa ini merupakan cerita animasi komedi, bukan kejadian nyata dalam pertandingan sepak bola profesional.</strong></p>\r\n\r\n<p>Sumber: TikTok @ruangmotionofficial.</p>', 'articles/avfKPNuOFznFqxqN9ohQC6GZkN40ga6y7EQqPQwJ.jpg', 'published', '2026-12-05 01:48:39', '2026-12-05 01:34:27', '2026-12-05 01:48:39'),
(12, 3, 6, 'Viral Sopir JakLingko Diduga Main Judol sambil Nyetir, Kini Dipecat', 'viral-sopir-jaklingko-diduga-main-judol-sambil-nyetir-kini-dipecat-e7pxne', '<p>Jakarta - Sopir angkutan JakLingko menjadi sorotan usai viral diduga menyetir sembari main judi online (judol). Kini, dia resmi dipecat.</p>\r\n\r\n<p>Kepala Departemen Humas dan CSR PT Transportasi Jakarta, Ayu Wardhani, mengatakan kejadian itu berlangsung pada 2 Desember. Dia mengonfirmasi pihak Transjakarta memecat sopir tersebut.</p>\r\n\r\n<p>\"Sebagai bentuk ketegasan dan menjaga integritas layanan, kami pastikan mitra pramudi operator yang bersangkutan telah diberhentikan secara permanen serta diblokir agar tidak lagi dapat bekerja di seluruh ekosistem Transjakarta,\" kata Ayu dalam keterangan resmi, Jumat (4/12), dikutip detik.</p>\r\n\r\n<p>Ayu menegaskan Transjakarta tak akan menoleransi pelanggaran yang berpotensi membahayakan keselamatan pelanggan.</p>\r\n\r\n<p>Dia juga meminta seluruh mitra operator meningkatkan pembinaan dan pengawasan terhadap pengemudi. Evaluasi berkala, kata Ayu, akan terus dilakukan untuk memastikan setiap pramudi menjalankan tugas sesuai aturan.</p>\r\n\r\n<p>\"Transjakarta tidak menoleransi segala bentuk pelanggaran yang dapat membahayakan keselamatan maupun melanggar aturan,\" ujar Ayu.</p>\r\n\r\n<p>Pemecatan itu bermula usai video pengemudi JakLingko rute 33 dari arah Jakarta Kota diduga main judol viral di media sosial. Dalam rekaman itu tampak HP dalam kondisi landscape berada di depan kemudi, menutupi angka yang mengatur kecepatan.</p>\r\n\r\n<p>HP tersebut menampilkan permainan yang diduga mirip judi slot dengan tampilan khasnya warna-warni dan mencolok.</p>\r\n\r\n<p>Terlihat pula tangan sopir mengendalikan kemudi, sembari kepala yang tampaknya berusaha menilik layar HP. Penumpang juga mengaku melihat pengemudi menunduk beberapa kali ke arah gawai.</p>\r\n\r\n<p>Para penumpang dan netizen khawatir kondisi itu membahayakan keamanan lalu lintas serta keselamatan orang-orang yang naik JakLingko di dalamnya.</p>', 'articles/Tna7G60YYh9VZ2IteoqKW59TlyILZnH9yudyABqb.jpg', 'published', '2026-12-05 01:48:35', '2026-12-05 01:40:40', '2026-12-05 01:48:35'),
(13, 3, 7, 'Irak Menolak Wilayahnya Digunakan untuk Perang', 'irak-menolak-wilayahnya-digunakan-untuk-perang-kbpp40', '<p>Jakarta - Presiden Irak Nizar Amedi mengatakan menolak penggunaan wilayah atau ruang udaranya untuk dijadikan wilayah perang antar negara lain.</p>\r\n\r\n<p>Pernyataan itu disampaikan Amedi pada KTT ke-18 Organisasi Kerjasama Ekonomi (ECO) di ibu kota Iran, yang dihadirinya atas undangan Presiden Masoud Pezeshkian, Jumat (5/12).</p>\r\n\r\n<p>Menurut Amedi bahwa wilayah dan ruang udara Irak tidak boleh digunakan untuk tindakan permusuhan terhadap negara manapun dan bahwa Baghdad terus bekerja sama dengan tetangga serta mitranya untuk meredakan ketegangan, menurut pernyataan dari kantor kepresidenan Irak.</p>\r\n\r\n<p>Ia menekankan bahwa hubungan baik bertetangga dengan Iran didasarkan pada penghormatan terhadap kedaulatan kedua negara serta hak mereka untuk mengambil keputusan secara independen.</p>\r\n\r\n<p>Amedi menambahkan bahwa kepentingan keamanan bersama di kawasan memberikan tanggung jawab kepada negara-negara untuk menjaga saluran konsultasi tetap terbuka, bahkan dalam keadaan yang paling sulit sekalipun.</p>\r\n\r\n<p>Amedi mengatakan hubungan Irak dengan Iran berakar pada sejarah kontak yang panjang serta ikatan agama, budaya, dan sosial yang mendalam antara kedua bangsa.</p>\r\n\r\n<p>\"Dalam pandangan Irak, hubungan baik bertetangga didasarkan pada penghormatan terhadap kedaulatan kedua negara dan pengambilan keputusan secara mandiri, serta dialog yang jujur dan terstruktur mengenai isu-isu yang menjadi perhatian bersama,\" ucapnya.</p>\r\n\r\n<p>Pernyataannya muncul ketika pemerintahnya berupaya melindungi Irak dari dampak konfrontasi antara AS dan Iran.</p>\r\n\r\n<p>AS dan Israel melancarkan perang melawan Iran yang dibalas Teheran dengan serangan terhadap Israel dan fasilitas militer AS di negara-negara Arab pada Februari.</p>\r\n\r\n<p>Lima bulan kemudian, Washington dan Teheran menandatangani nota kesepahaman dan memulai negosiasi yang kemudian terhenti karena ketidaksepakatan mengenai kebebasan dan keamanan navigasi di Selat Hormuz, jalur strategis untuk pasokan energi dan perdagangan internasional.</p>', 'articles/w2frseW2CIYm8tj6yra9RyBMFb7kuYz9JgnKB3pY.jpg', 'published', '2026-12-05 01:48:30', '2026-12-05 01:47:43', '2026-12-05 01:48:30'),
(14, 3, 4, 'Mourinho Akui Tchouameni Layak Dikartu Merah, tapi Tetap Sentil VAR', 'mourinho-akui-tchouameni-layak-dikartu-merah-tapi-tetap-sentil-var-6mxift', '<p><strong>Jakarta</strong> - <strong>Jose Mourinho</strong> menilai kartu merah<strong> Aurelien Tchoumeni</strong> saat <strong>Real Madrid</strong> imbang 1-1 lawan <strong>Athletic Bilbao</strong> sudah tepat. Hanya saja <strong>Mourinho</strong> menyoroti inkonsistensi VAR.</p>\r\n\r\n<p>Laga <strong>Athletic Bilbao</strong> Vs <strong>Real Madrid</strong> dalam lanjutan <strong>LaLiga </strong>digelar di Estadio San Mames, Minggu (6/12/2026) dini hari WIB. Madrid sudah harus bermain dengan 10 orang sejak menit ke-33 setelah Tchouameni mendapat kartu merah.</p>\r\n\r\n<p>Tchouameni awalnya hanya mendapat kartu kuning atas pelanggarannya kepada Benat Gerenabarrena. Namun, wasit kemudian mengubah keputusannya menjadi kartu merah setelah meninjau kembali lewat VAR.</p>\r\n\r\n<p>Meski tidak mempermasalahkan kartu merah Tchouameni, Mourinho tetap mengkritik VAR. Ia menilai petugas VAR tidak konsisten.</p>\r\n\r\n<p>\"Saya kira kartu merahnya adil. Yang saya rasa aneh adalah ini adalah (petugas) VAR yang sama seperti pertandingan melawan Elche dan dia tidak memberikan dua kartu merah kepada pemain Elche,\" ujar Mourinho seperti dikutip beIN Sports.</p>\r\n\r\n<p>\"Hari ini, dia melakukan intervensi untuk membantu wasit. Saya kira itu memang kartu merah, tapi itu adalah VAR yang sama yang bekerja saat melawan Elche dan tidak membantu wasit dalam membuat keputusan dengan tepat.\"</p>\r\n\r\n<p>\"Hari ini, VAR menjalankan tugasnya, jujur saja. Satu-satunya yang aneh adalah dia tidak melakukannya ketika kami bicara soal situasi yang jelas yang sama di pertandingan lainnya. Aneh saja,\" katanya.</p>\r\n\r\n<p>Hasil seri ini membuat Madrid semakin tertinggal dari Barcelona di klasemen Liga Spanyol. Los Blancos yang ada di urutan kedua mengumpulkan 37 poin dan tertinggal delapan angka dari rivalnya itu.</p>', 'articles/yFbbsxuAlOI3Ds4P1kyuIRvtvqbvnxueDXq4e8Bf.jpg', 'published', '2026-12-06 22:39:01', '2026-12-06 22:26:00', '2026-12-06 22:39:01'),
(15, 3, 5, 'PMGC 2026: Bigetron by Vitality Gagal Amankan Tiket Grand Finals!', 'pmgc-2026-bigetron-by-vitality-gagal-amankan-tiket-grand-finals-u2jr9y', '<p>Usai sudah perjalanan Bigetron by Vitality di PUBG Mobile Global Championship (PMGC) 2026.</p>\r\n\r\n<p>Setelah harus bermain tanpa Federales di babak grup karena kendala visa, wakil Indonesia ini kembali diperkuat sang pemain di babak <em>Last Chance</em>.</p>\r\n\r\n<p>Bigetron sempat menutup hari pertama di posisi keempat, tetapi akhirnya finis di urutan kedelapan di Istanbul, Turki, pada Minggu (6/12/2026).</p>\r\n\r\n<p>Hanya tiga tim teratas yang berhak melaju ke <em>Grand Finals</em>.</p>\r\n\r\n<p>Sempat Peringkat Keempat, Bigetron Kehilangan Peluang di Hari Kedua</p>\r\n\r\n<p>Bigetron harus menempuh jalur <em>Last Chance</em> setelah finis di posisi kedelapan Grup Red dengan 75 poin.</p>\r\n\r\n<p>Peluang mereka untuk lolos masih terbuka hingga separuh babak <em>Last Chance</em>.</p>\r\n\r\n<p>Dari enam pertandingan pertama, Bigetron mengumpulkan 51 poin dan hanya terpaut delapan poin dari RoW Esports yang saat itu menempati peringkat ketiga.</p>\r\n\r\n<p>Dua pertandingan terbaik Bigetron datang pada hari pertama.</p>\r\n\r\n<p>Mereka membuka persaingan dengan finis di posisi kedua dan mengantongi 12 eliminasi.</p>\r\n\r\n<p>Pada pertandingan keempat, Bigetron kembali menjadi tim terakhir yang tumbang, kali ini dengan 11 eliminasi.</p>\r\n\r\n<p>Dua laga itu saja menyumbang 35 dari 51 poin mereka.</p>\r\n\r\n<p>Pada hari penentuan, Bigetron hanya menambah 24 poin dari enam pertandingan.</p>\r\n\r\n<p>Perolehan tertinggi mereka hari itu adalah tujuh poin pada laga ke-10.</p>\r\n\r\n<p>Bigetron kemudian mendapat lima poin pada laga ke-11 dan menutup pertandingan terakhir tanpa poin.</p>\r\n\r\n<p>Dengan total 75 poin, mereka finis 20 poin di bawah batas lolos.</p>\r\n\r\n<p>Tiga tiket terakhir menjadi milik NS RedForce, Nigma Galaxy, dan BRX MSM.</p>\r\n\r\n<p>NS RedForce memuncaki klasemen <em>Last Chance</em> dengan 143 poin, disusul Nigma Galaxy dengan 97 poin. Perebutan tiket ketiga jauh lebih ketat.</p>\r\n\r\n<p>BRX MSM dan RoW Esports sama-sama mengoleksi 95 poin, tetapi BRX MSM menempati posisi ketiga di klasemen akhir.</p>\r\n\r\n<p>Hasil tersebut membuat <strong>AK Gold Esports menjadi satu-satunya wakil Indonesia di Grand Finals PMGC 2026</strong>.</p>\r\n\r\n<p>AK Gold sudah lebih dulu mengamankan tempat setelah menjuarai <em>The Gauntlet</em> dengan 108 poin.</p>\r\n\r\n<p>Satar dan rekan-rekannya akan kembali bertanding pada 11–13 Desember 2026 di Istanbul untuk memperebutkan gelar juara dunia bersama 15 tim lainnya.</p>\r\n\r\n', 'articles/xxfzol7dsUOjBMTyl20RMseETiHPW5kwxhWo3aS8.jpg', 'published', '2026-12-06 22:38:52', '2026-12-06 22:33:53', '2026-12-06 22:38:52'),
(16, 3, 6, '3 Hal Diketahui di RUU Perlindungan Anak', '3-hal-diketahui-di-ruu-perlindungan-anak-2nocnv', '<p>Jakarta - Revisi UU (RUU) Perlindungan Anak semakin dekat akan menjadi usul inisiatif DPR. Parlemen dan pemerintah akan membahas RUU Perlindungan Anak setelah disahkan menjadi usul inisiatif DPR dalam rapat paripurna.</p>\r\n\r\n<p>Berdasarkan catatan detikcom, Selasa (8/12/2026), perubahan UU Perlindungan Anak semakin mencuat di Senayan setelah tewasnya seorang siswi SMA di Malang, Jawa Timur (Jatim), bernama Silva Nur Intania Putri (17), di tangan sejumlah siswi dan siswa lainnya. Silva mengalami perundungan hingga pengeroyokan sebelum dinyatakan tewas.</p>\r\n\r\n<p>Selain kematian Silva di Malang, ada pula anak di Bandung, Jawa Barat (Jabar), bernama Reza Dian Pratama tewas akibat dikeroyok oleh sejumlah anak lainnya. Para pelaku anak berhadapan dengan hukum (ABH) tersebut kini sudah ditangkap oleh pihak kepolisian.</p>\r\n\r\n<p>Kembali ke Senayan, Badan Legislasi (Baleg) DPR kemudian mengebut pembahasan RUU Perlindungan Anak dan RUU Sistem Peradilan Anak setelah sejumlah kasus kematian anak akibat tindak pidana anak lainnya. Baleg DPR menyepakati RUU Perlindungan Anak menjadi usul inisiatif DPR.</p>\r\n\r\n<p>Poin-poin Penting di RUU Perlindungan Anak</p>\r\n\r\n<p>Selain itu, Doli mengatakan pembahasan RUU Perlindungan Anak sebagai usul inisiatif DPR telah dilakukan dengan sejumlah pihak. Panja telah menyepakati akan ada 8 poin penting dalam RUU Perlindungan Anak.</p>\r\n\r\n<p>\"Setiap poin di dalamnya lahir dari keprihatinan nyata atas penderitaan anak Indonesia dan dirumuskan sebagai jawaban atas kebutuhan perlindungan yang mendesak,\" kata Doli saat menyampaikan laporan kerja panja.</p>\r\n\r\n<p>Berikut 8 poin penting yang telah disepakati Panja RUU Perlindungan Anak:</p>\r\n\r\n<p>1. Penambahan definisi pengasuhan anak.</p>\r\n\r\n<p>2. ⁠Penguatan hak anak, antara lain dengan menambahkan hak untuk beribadah sesuai dengan kepercayaannya, hak atas pengasuhan dan lingkungan pengasuhan yang layak, hak atas perlindungan dari perlakuan salah dan kejahatan seksual baik di lingkungan fisik maupun di ruang digital, serta hak atas bantuan lainnya termasuk konsultasi dari psikolog.</p>\r\n\r\n<p>3. ⁠Penguatan kewajiban dan tanggung jawab pemerintah pusat, pemerintah daerah, dan pemerintah desa melalui koordinasi lintas sektor, perwujudan Indonesia Layak Anak, Provinsi Layak Anak, Kabupaten Kota Layak Anak, dan Desa Layak Anak, pencegahan perkawinan pada usia anak, serta dukungan terhadap penyelenggaraan pengasuhan anak yang berkualitas.</p>\r\n\r\n<p>4. ⁠Penambahan kewajiban dan tanggung jawab orang tua, termasuk mengenai pengasuhan di era digital.</p>\r\n\r\n<p>5. ⁠Penegasan hak anak yang dilahirkan dari perkawinan campuran atas pencatatan kelahiran dan dokumen kependudukan.</p>\r\n\r\n<p>6. ⁠Pengaturan mengenai pengasuhan anak yang meliputi prinsip, kelompok usia, serta pengasuhan keluarga, pengasuhan sementara dan pengasuhan pengganti, kompetensi pengasuh, serta perizinan penyelenggara pengasuhan sementara dan pengganti.</p>\r\n\r\n<p>7. ⁠Penguatan peran serta masyarakat termasuk masyarakat adat dalam pengasuhan anak, literasi perlindungan anak, dan pencegahan perkawinan usia anak.</p>\r\n\r\n<p>8. ⁠Penambahan dan penyesuaian larangan dan ketentuan pihak pidana, termasuk mengenai penggunaan kecerdasan artifisial untuk melakukan eksploitasi terhadap anak, pemerasan seksual terhadap anak, dan child grooming.</p>', 'articles/EqzsYT1mjAJfQdTZJvUw06RBs1XbRUtqlNdO9HtG.jpg', 'published', '2026-12-07 22:24:18', '2026-12-07 22:15:46', '2026-12-07 22:24:18'),
(17, 3, 7, 'Anggota Kongres AS Kecam Trump Minta Rp 27.579 T untuk Perang Lawan Iran', 'anggota-kongres-as-kecam-trump-minta-rp-27579-t-untuk-perang-lawan-iran-4qikoi', '<p>Jakarta - Anggota Kongres Amerika Serikat (AS) dari Partai Demokrat, Rashida Tlaib, mengecam keras Presiden AS Donald Trump dan jajarannya yang mengusulkan pendanaan militer sebesar USD 1,5 triliun atau Rp 27.579 triliun yang akan digunkana untuk perang melawan Iran. Dia menyebut permintaan itu tak bisa diterima karena diusulkan di tengah kondisi kebuntuan anggaran AS.</p>\r\n\r\n<p>Dilansir Aljazeera, Selasa (8/12/2026), Rashida Tlaib mengkritik usulan rancangan undang-undang pendanaan Pentagon sebesar USD 1,5 triliun dari pemerintahan Trump. Padahal, kata dia, AS tengah menghadapi potensi penutupan akibat kebuntuan anggaran.</p>\r\n\r\n<p>\"Minggu ini, Kongres akan memperdebatkan rancangan undang-undang pendanaan federal. Trump menginginkan tambahan USD 1,5 triliun untuk perang mengerikannya melawan Iran,\" tulis Tlaib di platform X.</p>\r\n\r\n<p>Dia juga menyoroti Pentagon yang sudah 9 kali gagal melakukan audit. \"Padahal Pentagon baru saja gagal dalam audit untuk kesembilan kalinya secara berturut-turut,\" imbuhnya.</p>\r\n\r\n<p>Dia menyebut luar angkasa, kecerdasan super atau super intelligence -- istilah Trump untuk menyebut kecerdasan buatan atau AI, kemudian amunisi, dan sistem otonom sebagai prioritas investasi utama.</p>\r\n\r\n<p>\"Kita sangat membutuhkan Kongres untuk mengesahkan anggaran presiden bagi departemen kita, guna memastikan prajurit kita, orang-orang terbaik Amerika, kelompok 1 persen yang sesungguhnya, tidak akan pernah terlibat dalam pertemuan yang seimbang,\" ujar Menhan AS tersebut, merujuk pada pertempuran di mana peluang menang dan kalah sama besarnya.</p>\r\n\r\n', 'articles/ZTjAXgz6w6emoglTniWpy8mhjHm2BSB0pxJKwLUN.jpg', 'published', '2026-12-07 22:24:12', '2026-12-07 22:23:28', '2026-12-07 22:24:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-damar12@gmail.com|127.0.0.1', 'i:1;', 1796488681),
('laravel-cache-damar12@gmail.com|127.0.0.1:timer', 'i:1796488681;', 1796488681);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(2, 'Kebugaran', 'kebugaran', NULL, '2026-12-02 09:32:04', '2026-12-04 07:41:12'),
(3, 'Bursa Dan Valas', 'bursa-dan-valas', NULL, '2026-12-04 07:58:44', '2026-12-04 07:58:59'),
(4, 'Olahraga', 'olahraga', NULL, '2026-12-05 00:38:49', '2026-12-05 00:38:49'),
(5, 'Game', 'game', NULL, '2026-12-05 00:40:31', '2026-12-05 00:40:31'),
(6, 'Nasional', 'nasional', 'Berita terbaru di Indonesia', '2026-12-05 00:41:27', '2026-12-05 00:41:27'),
(7, 'Internasional', 'internasional', 'Peristiwa dan berita dunia', '2026-12-05 00:42:02', '2026-12-05 00:42:02'),
(8, 'Hiburan', 'hiburan', 'Film, musik, dan selebritas', '2026-12-05 00:43:55', '2026-12-05 00:43:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `comments`
--

INSERT INTO `comments` (`id`, `article_id`, `user_id`, `content`, `created_at`, `updated_at`) VALUES
(2, 6, 2, 'wow', '2026-12-04 07:57:34', '2026-12-04 07:57:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_02_151051_add_role_to_users_table', 2),
(5, '2026_12_02_152946_add_role_to_users_table', 3),
(6, '2026_12_02_153745_add_role_to_users_table', 4),
(7, '2026_12_02_155323_create_categories_table', 5),
(8, '2026_12_02_161038_create_articles_table', 6),
(9, '2026_12_02_165521_create_comments_table', 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('4NYNeIITokW8oclBJpRNtoNVn3lh8JDAOrlZSvjv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiNlF6NEltMmZwVHBWNFB2U1NpQXBhMWZOR2ZiZEE1V1doSTRwaE83cyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796706384),
('b2nDYGCk00t1ZtyvRzqvob3r4dVW49wmiljKLA7O', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQmdLT3VCbDA3T3kxcUZFbk9GdzVPNThvQ1k2dnBaSlVzd0VRWExJYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMiI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796625124),
('CgVFYHLb0n3lG2q7gq2xiwUUp8bEztHF6gpJHRwc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNkQ5Q1gxS09rdGd2SW1scXlWUUdkQmlQZDg0RlRMdmNNRk1IVVo1bSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMiI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796625155),
('j14Uqmb1bnJqMrOU2cjxRMOHJ3EDuottlV1xiydy', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOWtiNjhpRzV2TzA2V2FTQUIzWWpTYmV5VzhNbnVBcU1UbFppSTZaOCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMi8/cGFnZT0yIjtzOjU6InJvdXRlIjtzOjQ6ImhvbWUiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI2YmYzZjExN2JiOWRiODQ4YjU0M2U4NmJjYWZjZWY2N2EwYmJmYmYwNmM0MmY0OGYxNTRlN2Y5M2YyNmQzOWVmIjt9', 1796629201),
('QLuA24JZQRrcBIvN5Dksisyi1E9uH8Pt7ZtrJefE', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRkt1SEFhSmdiTnlLRXphak56YWFvVTlCWHN4OXVRSVU5TUJOd3BFUSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMi9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjZiZjNmMTE3YmI5ZGI4NDhiNTQzZTg2YmNhZmNlZjY3YTBiYmZiZjA2YzQyZjQ4ZjE1NGU3ZjkzZjI2ZDM5ZWYiO30=', 1796707546);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'pembaca'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'damar', 'damar12@gmail.com', NULL, '$2y$12$.YOtXKU4qJCtonR3yBRnO.IRz9HxEjG0hdWEU4bift7OnCVuNeM6.', NULL, '2026-12-02 08:09:12', '2026-12-02 08:09:12', 'pembaca'),
(2, 'Administrator', 'admin@portal.test', NULL, '$2y$12$HzuFJEjFajQ.ZaXb2e1BZ.PGIjz99PttCbq8DM5len2BD/asd1Cie', NULL, '2026-12-02 08:40:55', '2026-12-02 08:40:55', 'admin'),
(3, 'Penulis Berita', 'penulis@portal.test', NULL, '$2y$12$UZ2IzwvXrs5niWMSjB8UjuHl75vvcKF7EHc3j8EMY39w9.7L5lGQi', NULL, '2026-12-02 08:40:55', '2026-12-02 08:40:55', 'penulis'),
(4, 'gibran', 'gib@gmail.com', NULL, '$2y$12$Q8BiGOtCQDDg7jzNHh40Zuk5VxH3PnU/3fqL3kfFMweTkCvcJfo4S', NULL, '2026-12-05 09:37:47', '2026-12-05 09:37:47', 'pembaca');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`),
  ADD KEY `articles_user_id_foreign` (`user_id`),
  ADD KEY `articles_category_id_foreign` (`category_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indeks untuk tabel `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_article_id_foreign` (`article_id`),
  ADD KEY `comments_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `articles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
