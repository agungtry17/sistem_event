-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table sistem_event.ambassador
CREATE TABLE IF NOT EXISTS `ambassador` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `kategori_id` bigint unsigned DEFAULT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_waktu` time DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `instagram` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` int unsigned NOT NULL DEFAULT '0',
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ambassador_event_id_foreign` (`event_id`),
  KEY `ambassador_kategori_id_foreign` (`kategori_id`),
  CONSTRAINT `ambassador_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ambassador_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_lomba` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.ambassador: ~2 rows (approximately)
INSERT INTO `ambassador` (`id`, `event_id`, `kategori_id`, `nama`, `jenis`, `foto`, `target_waktu`, `bio`, `instagram`, `urutan`, `status`, `created_at`, `updated_at`) VALUES
	(1, 12, NULL, 'Robi Syianturi', 'ambassador', 'OA1C7eFu8SzAvn1Yqa8bqS56RJSEr1zDwciXFIxW.jpg', NULL, 'Pemegang rekor nasional maraton putra (2:15:04 di Gold Coast Marathon 2025) dan peraih emas maraton putra SEA Games 2025.', 'robisyianturi', 1, 'aktif', '2026-12-09 03:24:19', '2026-12-17 21:59:54'),
	(2, 13, NULL, 'Odekta Elvina Naibaho', 'ambassador', 'HLhkUAEqCfJCiJONWmsAa1j1A0KBNakhockYvlB9.jpg', NULL, 'Pemegang rekor nasional maraton putri (2:31:34) dan peraih emas maraton putri di SEA Games.', 'odekta_elvina_naibaho', 2, 'aktif', '2026-12-16 19:33:31', '2026-12-17 22:05:44');

-- Dumping structure for table sistem_event.berita
CREATE TABLE IF NOT EXISTS `berita` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(170) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'berita',
  `ringkasan` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','terbit') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `terbit_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `berita_slug_unique` (`slug`),
  KEY `berita_event_id_foreign` (`event_id`),
  KEY `berita_user_id_foreign` (`user_id`),
  CONSTRAINT `berita_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE SET NULL,
  CONSTRAINT `berita_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.berita: ~2 rows (approximately)
INSERT INTO `berita` (`id`, `event_id`, `user_id`, `judul`, `slug`, `jenis`, `ringkasan`, `isi`, `gambar`, `status`, `terbit_at`, `created_at`, `updated_at`) VALUES
	(1, 12, 1, 'Pengambila Racepack', 'pengambila-racepack', 'berita', 'yfiewwegwcjhiwhwkk', 'ugeqgukwckjcwjck', 'J7eT35sSXF7tFdjYTirOzyN0s4ojzdiJb7Y0jibM.png', 'terbit', '2026-12-09 10:03:00', '2026-12-09 03:03:31', '2026-12-17 01:07:05'),
	(2, 12, 1, 'Jadwal Pengambilan Race Pack Borobudur Marathon', 'jadwal-pengambilan-race-pack-borobudur-marathon', 'berita', 'Race pack Borobudur Marathon dapat diambil pada [tanggal] di [lokasi]. Simak jadwal, syarat, dan ketentuan pengambilannya.', 'Halo, Runners!\r\n\r\nHari perlombaan Borobudur Marathon semakin dekat. Bagi peserta yang pendaftarannya sudah terkonfirmasi dan pembayarannya lunas, silakan mengambil race pack sesuai jadwal berikut.\r\n\r\nJADWAL DAN LOKASI\r\nTanggal : [tanggal mulai] - [tanggal selesai]\r\nWaktu   : [jam buka] - [jam tutup] WIB\r\nTempat  : [nama tempat dan alamat]\r\n\r\nISI RACE PACK\r\n- Nomor dada (BIB)\r\n- Jersey sesuai ukuran saat pendaftaran\r\n- Tas peserta\r\n- [item lainnya]\r\n\r\nSYARAT PENGAMBILAN\r\n1. Menunjukkan bukti pendaftaran atau e-ticket.\r\n2. Membawa KTP, SIM, atau paspor asli.\r\n3. Pengambilan yang diwakilkan wajib membawa surat kuasa, salinan identitas peserta, dan identitas asli penerima kuasa.\r\n\r\nKETENTUAN\r\n- Periksa nama, nomor dada, kategori, dan ukuran jersey sebelum meninggalkan lokasi.\r\n- Race pack yang tidak diambil sampai batas waktu dianggap hangus.\r\n- Nomor dada tidak boleh dipindahtangankan kepada orang lain.\r\n\r\nINFORMASI\r\nWhatsApp  : [nomor panitia]\r\nEmail     : [email panitia]\r\nInstagram : [akun resmi]\r\n\r\nSampai jumpa di garis start, Runners!\r\n\r\nPanitia Borobudur Marathon', '2xe5dtNEW6MiLUvUiow555TAzL2B8MP7jEVGzglj.jpg', 'terbit', '2026-12-17 01:52:00', '2026-12-16 07:15:21', '2026-12-16 18:53:23');

-- Dumping structure for table sistem_event.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.cache: ~4 rows (approximately)
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
	('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1797499137),
	('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1797499137;', 1797499137),
	('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1797569145),
	('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1797569145;', 1797569145);

-- Dumping structure for table sistem_event.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.cache_locks: ~0 rows (approximately)

-- Dumping structure for table sistem_event.events
CREATE TABLE IF NOT EXISTS `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quota` int unsigned NOT NULL DEFAULT '0',
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `status` enum('draft','published','finished') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.events: ~9 rows (approximately)
INSERT INTO `events` (`id`, `title`, `slug`, `description`, `location`, `quota`, `start_date`, `end_date`, `banner`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
	(12, 'Borobudur Marathon', 'borobudur-marathon', 'Ajang maraton bergengsi yang memadukan olahraga, wisata sejarah, dan pemberdayaan UMKM lokal. Event ini sangat terkenal dengan keramahan dan sorak-sorai warga desa sekitar Borobudur yang menyemangati pelari di sepanjang rute tanjakan dan turunan.', 'Kompleks Taman Lumbini, Candi Borobudur, Magelang, Jawa Tengah', 500, '2026-12-26 00:00:00', '2026-12-26 00:00:00', 'cIY5AAQ75YwJUT0LiYyTamTNeyoTbNiKFDE2FLwx.jpg', 1, 'published', '2026-12-02 03:09:20', '2026-12-14 02:40:45'),
	(13, 'Maybank Marathon', 'maybank-marathon', 'Satu-satunya lomba maraton di Indonesia dengan predikat Elite Label dari World Athletics yang menawarkan rute pedesaan Bali serta sambutan kesenian warga lokal di sepanjang jalan.', 'Gianyar, Bali', 500, '2026-12-19 00:00:00', '2026-12-19 00:00:00', 'VAZL03uN4IleDtAu1euyf79RPNlxHmFqgYXKXcxK.jpg', 0, 'published', '2026-12-02 03:36:16', '2026-12-14 02:40:12'),
	(16, 'BTN Jakarta International Marathon', 'btn-jakarta-international-marathon', 'Lomba maraton utama di ibu kota yang menawarkan pengalaman berlari melintasi jalan-jalan protokol ikonik Jakarta dengan standar penutupan jalan penuh (sterile road) demi keamanan dan kenyamanan pencatatan waktu terbaik pelari.', 'Kawasan Monumen Nasional (Monas) hingga Stadion Utama Gelora Bung Karno (GBK), DKI Jakarta', 500, '2027-01-02 00:00:00', '2027-01-03 00:00:00', '9bTG1E8CUzrXupKyCeZHPCA3Ccw7adspZxFVTTYi.jpg', 0, 'published', '2026-12-14 02:21:22', '2026-12-14 02:21:22'),
	(17, 'Mandiri Jogja Marathon', 'mandiri-jogja-marathon', 'Event lari yang mengambil garis start dan finis di pelataran Candi Prambanan. Pelari diajak melintasi area persawahan, situs candi bersejarah seperti Candi Plaosan, serta menikmati sajian kuliner khas Yogyakarta di titik-titik penyegaran.', 'Kawasan Candi Prambanan, Sleman, Daerah Istimewa Yogyakarta', 500, '2026-12-23 00:00:00', '2026-12-23 00:00:00', 'CmhNnfbqnP6g6YfS6Tgr9HTgpHpaSXlxIp3iPR1v.jpg', 0, 'published', '2026-12-14 02:23:47', '2026-12-14 02:39:57'),
	(18, 'Jakarta Running Festival (JRF)', 'jakarta-running-festival-jrf', 'Festival lari berskala besar yang dirancang inklusif untuk semua kalangan, mulai dari pelari pemula, keluarga, hingga atlet profesional yang mengejar kualifikasi maraton internasional di rute datar perkotaan Jakarta.', 'Kawasan Gelora Bung Karno (GBK), Senayan, DKI Jakarta', 500, '2026-12-28 00:00:00', '2026-12-28 00:00:00', '7LMKVD9v5ZAIrPyCmncikg4Ly7gELPDLPnM8NypQ.jpg', 0, 'published', '2026-12-14 02:27:22', '2026-12-14 02:39:40'),
	(19, 'Tugu Muda Marathon', 'tugu-muda-marathon', 'Ajang maraton tahunan kebanggaan Jawa Tengah yang menyajikan rute datar (flat course) melintasi ikon bersejarah Kota Semarang, seperti Lawang Sewu, Tugu Muda, hingga kawasan Kota Lama.', 'Kawasan Balai Kota / Simpang Lima, Kota Semarang, Jawa Tengah', 500, '2027-01-16 00:00:00', '2027-01-16 00:00:00', 'vWIdovIZZ8QwFibWJMLr7khrzfJEGKvIKEgyjk0D.jpg', 0, 'published', '2026-12-14 02:32:54', '2026-12-14 02:39:14'),
	(20, 'Bromo Marathon', 'bromo-marathon', 'Lomba lari dengan tantangan elevasi ekstrem dan jalur campuran aspal serta jalan setapak pegunungan di ketinggian lebih dari 1.800 mdpl, menyuguhkan panorama kaldera Gunung Bromo yang spektakuler.', 'Tosari, Kabupaten Pasuruan, Jawa Timur (Kawasan Taman Nasional Bromo Tengger Semeru)', 500, '2027-01-06 00:00:00', '2027-01-06 00:00:00', 'iLBhdMZxtPHZet5IEsjNuAmlAaEqUUbHyM61Kjp7.jpg', 0, 'published', '2026-12-14 02:35:06', '2026-12-14 02:38:58'),
	(21, 'BCA CitraLand Marathon', 'bca-citraland-marathon', 'Salah satu event lari terbesar di Jawa Timur yang terkenal dengan fasilitas race village modern dan kehadiran kategori Ekiden (estafet tim) selain nomor maraton individu, melintasi jalanan luas dan tertata di kawasan Surabaya Barat.', 'Kawasan CitraLand, Surabaya Barat, Jawa Timur', 500, '2026-12-30 00:00:00', '2026-12-30 00:00:00', 'anoLczTZ9DmKCqXKuwPpDCtOpp7cdlkKUVts4c7x.jpg', 0, 'published', '2026-12-14 02:36:21', '2026-12-14 02:38:43'),
	(22, 'Summarecon Bandung Run Fest', 'summarecon-bandung-run-fest', 'Event maraton di Kota Kembang yang memanfaatkan udara sejuk Bandung serta jalur boulevard yang lebar dan teratur dengan latar pemandangan pegunungan Bandung Timur.', 'Kawasan Summarecon Bandung, Gedebage, Kota Bandung, Jawa Barat', 490, '2026-12-28 00:00:00', '2026-12-28 00:00:00', 'VLt0WdpKTTxniQcIjmPb5nkCJuN2ti8tUmiA016h.jpg', 0, 'published', '2026-12-14 02:38:18', '2026-12-14 02:38:18'),
	(23, 'Makassar Half Marathon', 'makassar-half-marathon', 'Ajang lari jalan raya terbesar di kawasan Indonesia Timur yang menyajikan rute pesisir pantai di sekitar Pantai Losari dan ikon-ikon kota Makassar dengan atmosfer pesta olahraga dan kuliner khas Sulawesi Selatan.', 'Anjungann Pantai Losari, Kota Makassar, Sulawesi Selatan', 500, '2027-01-24 00:00:00', '2027-01-24 00:00:00', 'JwG2CtNEdCN7BIToTQMSqb0hrHBVcf2vG8MR1tdx.jpg', 0, 'published', '2026-12-14 02:42:18', '2026-12-16 20:42:50');

-- Dumping structure for table sistem_event.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table sistem_event.hasil_lomba
CREATE TABLE IF NOT EXISTS `hasil_lomba` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pendaftaran_id` bigint unsigned NOT NULL,
  `waktu_tempuh_detik` int unsigned DEFAULT NULL,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'finish',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hasil_lomba_pendaftaran_id_unique` (`pendaftaran_id`),
  CONSTRAINT `hasil_lomba_pendaftaran_id_foreign` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.hasil_lomba: ~3 rows (approximately)
INSERT INTO `hasil_lomba` (`id`, `pendaftaran_id`, `waktu_tempuh_detik`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
	(2, 1, 9005, 'finish', NULL, '2026-12-09 20:10:52', '2026-12-09 20:10:52'),
	(3, 4, 5700, 'finish', NULL, '2026-12-16 06:55:03', '2026-12-16 06:55:03'),
	(4, 6, NULL, 'dnf', NULL, '2026-12-16 06:55:43', '2026-12-16 06:55:43'),
	(5, 5, 4800, 'finish', NULL, '2026-12-16 06:57:31', '2026-12-16 06:57:31');

-- Dumping structure for table sistem_event.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.jobs: ~0 rows (approximately)

-- Dumping structure for table sistem_event.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.job_batches: ~0 rows (approximately)

-- Dumping structure for table sistem_event.kategori_lomba
CREATE TABLE IF NOT EXISTS `kategori_lomba` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jarak_km` decimal(5,2) NOT NULL,
  `biaya` int unsigned NOT NULL DEFAULT '0',
  `kuota` int unsigned NOT NULL,
  `usia_minimum` tinyint unsigned NOT NULL DEFAULT '0',
  `jenis_kelamin` enum('umum','putra','putri') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'umum',
  `waktu_mulai` time DEFAULT NULL,
  `batas_waktu_menit` smallint unsigned DEFAULT NULL,
  `nomor_dada_mulai` int unsigned DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_lomba_event_id_nama_unique` (`event_id`,`nama`),
  CONSTRAINT `kategori_lomba_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.kategori_lomba: ~22 rows (approximately)
INSERT INTO `kategori_lomba` (`id`, `event_id`, `nama`, `jarak_km`, `biaya`, `kuota`, `usia_minimum`, `jenis_kelamin`, `waktu_mulai`, `batas_waktu_menit`, `nomor_dada_mulai`, `deskripsi`, `status`, `deleted_at`, `created_at`, `updated_at`) VALUES
	(2, 13, '21k', 21.00, 250000, 500, 17, 'umum', '08:00:00', 180, 1000, 'Kategori setengah maraton yang menuntut perpaduan antara kecepatan dan daya tahan tubuh, sering menjadi batu loncatan utama sebelum mencoba maraton penuh.', 'aktif', NULL, '2026-12-03 21:22:32', '2026-12-14 02:50:34'),
	(3, 12, '21k Umum', 21.00, 100000, 500, 17, 'umum', '07:00:00', 180, 2000, 'Kategori setengah maraton yang menuntut perpaduan antara kecepatan dan daya tahan tubuh, sering menjadi batu loncatan utama sebelum mencoba maraton penuh.', 'aktif', NULL, '2026-12-03 21:31:32', '2026-12-14 02:49:14'),
	(4, 13, '10K', 10.00, 125000, 500, 15, 'umum', '08:00:00', 120, 1500, 'Kategori lari jarak menengah yang cocok bagi pelari pemula yang ingin naik tingkat dari 5K maupun pelari berpengalaman yang mengincar kecepatan maksimal (personal best).', 'aktif', NULL, '2026-12-14 02:52:43', '2026-12-14 02:55:19'),
	(5, 13, '42k', 42.00, 500000, 500, 18, 'umum', '08:00:00', 420, 3000, 'Kategori puncak dalam lomba lari jalan raya (road race) yang menguji ketahanan fisik, strategi nutrisi, dan kekuatan mental secara maksimal dalam menempuh jarak standar maraton internasional.', 'aktif', NULL, '2026-12-14 02:54:59', '2026-12-14 02:54:59'),
	(6, 12, '10K', 10.00, 120000, 500, 15, 'umum', '08:00:00', 180, 1000, 'Kategori lari jarak menengah yang cocok bagi pelari pemula yang ingin naik tingkat dari 5K maupun pelari berpengalaman yang mengincar kecepatan maksimal (personal best).', 'aktif', NULL, '2026-12-14 02:56:34', '2026-12-14 02:56:34'),
	(8, 12, '42K', 42.00, 300000, 500, 18, 'umum', '08:00:00', 420, 3000, 'Kategori puncak dalam lomba lari jalan raya (road race) yang menguji ketahanan fisik, strategi nutrisi, dan kekuatan mental secara maksimal dalam menempuh jarak standar maraton internasional.', 'aktif', NULL, '2026-12-14 02:59:13', '2026-12-14 02:59:13'),
	(9, 16, '5K', 5.00, 65000, 500, 12, 'umum', '07:00:00', 120, 1000, 'Kategori lari jarak pendek yang paling ramah bagi pemula, sering dijadikan ajang perkenalan atmosfer lomba lari resmi (fun run) atau sarana melatih kecepatan singkat.', 'aktif', NULL, '2026-12-14 03:02:20', '2026-12-14 03:02:20'),
	(10, 16, '10K', 10.00, 100000, 500, 18, 'umum', '07:00:00', 180, 2000, 'Kategori lari jarak menengah yang cocok bagi pelari pemula yang ingin naik tingkat dari 5K maupun pelari berpengalaman yang mengincar kecepatan maksimal (personal best).', 'aktif', NULL, '2026-12-14 03:03:25', '2026-12-14 03:03:25'),
	(11, 16, '21K', 21.00, 200000, 500, 18, 'umum', '07:00:00', 180, 3000, 'Kategori setengah maraton yang menuntut perpaduan antara kecepatan dan daya tahan tubuh, sering menjadi batu loncatan utama sebelum mencoba maraton penuh.', 'aktif', NULL, '2026-12-14 03:04:36', '2026-12-14 03:04:36'),
	(12, 16, '42K', 42.00, 500000, 500, 18, 'umum', '07:00:00', 420, 4000, 'Kategori puncak dalam lomba lari jalan raya (road race) yang menguji ketahanan fisik, strategi nutrisi, dan kekuatan mental secara maksimal dalam menempuh jarak standar maraton internasional.', 'aktif', NULL, '2026-12-14 03:07:24', '2026-12-14 03:07:24'),
	(13, 17, '10K', 10.00, 150000, 500, 15, 'umum', '07:00:00', 120, 1000, 'Kategori lari jarak menengah yang cocok bagi pelari pemula yang ingin naik tingkat dari 5K maupun pelari berpengalaman yang mengincar kecepatan maksimal (personal best).', 'aktif', NULL, '2026-12-14 03:09:23', '2026-12-14 03:09:23'),
	(14, 17, '21K', 21.00, 200000, 500, 18, 'umum', '07:00:00', 180, 2000, 'Kategori setengah maraton yang menuntut perpaduan antara kecepatan dan daya tahan tubuh, sering menjadi batu loncatan utama sebelum mencoba maraton penuh.', 'aktif', NULL, '2026-12-14 03:10:16', '2026-12-14 03:10:16'),
	(15, 17, '42K', 42.00, 500000, 500, 18, 'umum', '07:00:00', 420, 3000, 'Kategori puncak dalam lomba lari jalan raya (road race) yang menguji ketahanan fisik, strategi nutrisi, dan kekuatan mental secara maksimal dalam menempuh jarak standar maraton internasional.', 'aktif', NULL, '2026-12-14 03:11:05', '2026-12-14 03:11:05'),
	(16, 18, '10K', 10.00, 200000, 500, 15, 'umum', '07:00:00', 120, 1000, 'Kategori lari jarak menengah yang cocok bagi pelari pemula yang ingin naik tingkat dari 5K maupun pelari berpengalaman yang mengincar kecepatan maksimal (personal best).', 'aktif', NULL, '2026-12-14 03:12:10', '2026-12-14 03:12:10'),
	(17, 18, '21K', 21.00, 350000, 500, 17, 'umum', '07:00:00', 180, 2000, 'Kategori setengah maraton yang menuntut perpaduan antara kecepatan dan daya tahan tubuh, sering menjadi batu loncatan utama sebelum mencoba maraton penuh.', 'aktif', NULL, '2026-12-14 03:13:10', '2026-12-14 03:13:10'),
	(18, 18, '42K', 42.00, 450000, 500, 18, 'umum', '07:00:00', 420, 3000, 'Kategori puncak dalam lomba lari jalan raya (road race) yang menguji ketahanan fisik, strategi nutrisi, dan kekuatan mental secara maksimal dalam menempuh jarak standar maraton internasional.', 'aktif', NULL, '2026-12-14 03:14:13', '2026-12-14 03:14:13'),
	(19, 19, '10K', 10.00, 150000, 500, 17, 'umum', '07:00:00', 120, 1000, 'Kategori lari jarak menengah yang cocok bagi pelari pemula yang ingin naik tingkat dari 5K maupun pelari berpengalaman yang mengincar kecepatan maksimal (personal best).', 'aktif', NULL, '2026-12-14 03:15:29', '2026-12-14 03:15:29'),
	(20, 19, '21K', 21.00, 200000, 500, 17, 'umum', '07:00:00', 180, 2000, 'Kategori setengah maraton yang menuntut perpaduan antara kecepatan dan daya tahan tubuh, sering menjadi batu loncatan utama sebelum mencoba maraton penuh.', 'aktif', NULL, '2026-12-14 03:16:37', '2026-12-14 03:16:37'),
	(21, 19, '42K', 42.00, 450000, 500, 18, 'umum', '07:00:00', 420, 3000, 'Kategori puncak dalam lomba lari jalan raya (road race) yang menguji ketahanan fisik, strategi nutrisi, dan kekuatan mental secara maksimal dalam menempuh jarak standar maraton internasional.', 'aktif', NULL, '2026-12-14 03:17:58', '2026-12-14 03:17:58'),
	(22, 20, '10K', 10.00, 120000, 500, 17, 'umum', '07:00:00', 120, 1000, 'Kategori lari jarak menengah yang cocok bagi pelari pemula yang ingin naik tingkat dari 5K maupun pelari berpengalaman yang mengincar kecepatan maksimal (personal best).', 'aktif', NULL, '2026-12-14 03:19:10', '2026-12-14 03:19:10'),
	(23, 20, '21K', 21.00, 250000, 500, 18, 'umum', '07:00:00', 180, 2000, 'Kategori setengah maraton yang menuntut perpaduan antara kecepatan dan daya tahan tubuh, sering menjadi batu loncatan utama sebelum mencoba maraton penuh.', 'aktif', NULL, '2026-12-14 03:20:27', '2026-12-14 03:20:27'),
	(24, 20, '42K', 42.00, 450000, 500, 18, 'umum', '07:00:00', 420, 3000, 'Kategori puncak dalam lomba lari jalan raya (road race) yang menguji ketahanan fisik, strategi nutrisi, dan kekuatan mental secara maksimal dalam menempuh jarak standar maraton internasional.', 'aktif', NULL, '2026-12-14 03:21:17', '2026-12-14 03:21:17');

-- Dumping structure for table sistem_event.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.migrations: ~25 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_12_02_041749_create_events_table', 1),
	(5, '2026_12_02_101721_add_quota_to_events_table', 2),
	(6, '2026_12_04_030212_create_kategori_lombas_table', 3),
	(7, '2026_12_04_072950_create_peserta_table', 4),
	(8, '2026_12_04_073342_create_pendaftaran_table', 4),
	(9, '2026_12_04_083025_create_pembayaran_table', 5),
	(10, '2026_12_04_090627_ubah_nomor_dada_pada_pendaftaran_table', 6),
	(11, '2026_12_04_103409_add_role_to_users_table', 7),
	(12, '2026_12_08_063622_create_hasil_lomba_table', 8),
	(13, '2026_12_09_040258_add_pengambilan_racepack_to_pendaftaran_table', 9),
	(14, '2026_12_09_050113_add_checkin_to_pendaftaran_table', 10),
	(15, '2026_12_09_055711_create_sponsor_table', 11),
	(16, '2026_12_09_095423_create_berita_table', 12),
	(17, '2026_12_09_100921_create_ambassador_table', 13),
	(18, '2026_12_09_113720_create_rundown_table', 14),
	(19, '2026_12_09_114527_create_rute_table', 15),
	(20, '2026_12_09_115550_create_lokasi_table', 16),
	(21, '2026_12_10_002534_create_pengaturan_table', 17),
	(22, '2026_12_17_070705_drop_rute_table', 18),
	(23, '2026_12_17_071417_drop_lokasi_table', 19),
	(24, '2026_12_17_071945_drop_rundown_table', 20),
	(25, '2026_12_17_082646_add_xendit_to_pendaftaran_table', 21);

-- Dumping structure for table sistem_event.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table sistem_event.pembayaran
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pendaftaran_id` bigint unsigned NOT NULL,
  `jumlah` int unsigned NOT NULL,
  `metode` enum('transfer','qris','tunai') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pengirim` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_bayar` date NOT NULL,
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('menunggu','diverifikasi','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `catatan_admin` text COLLATE utf8mb4_unicode_ci,
  `diverifikasi_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pembayaran_pendaftaran_id_foreign` (`pendaftaran_id`),
  CONSTRAINT `pembayaran_pendaftaran_id_foreign` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftaran` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.pembayaran: ~5 rows (approximately)
INSERT INTO `pembayaran` (`id`, `pendaftaran_id`, `jumlah`, `metode`, `nama_pengirim`, `tanggal_bayar`, `bukti`, `status`, `catatan_admin`, `diverifikasi_pada`, `created_at`, `updated_at`) VALUES
	(2, 1, 100000, 'qris', 'Agung Trylaksono', '2026-12-04', 'bukti-bayar/w4yTHTSyp2FB93xOJ5wxIZtQTOPy1sdATfUphwNu.png', 'diverifikasi', NULL, '2026-12-04 02:24:37', '2026-12-04 01:54:56', '2026-12-04 02:24:37'),
	(3, 3, 250000, 'transfer', 'Bayu Pradana', '2026-12-11', '4NLGgSJt99mJW0msRGmZbvkP2vTkc8NhxIgXvMiD.jpg', 'diverifikasi', NULL, '2026-12-17 02:21:58', '2026-12-11 08:31:58', '2026-12-17 02:21:58'),
	(4, 4, 250000, 'transfer', 'Agus Gustian', '2026-12-11', 'ua1jf269qfr2UVQuFvyByRLUXqlMNr0fUV9jUeO5.jpg', 'diverifikasi', NULL, '2026-12-14 04:02:08', '2026-12-11 08:54:35', '2026-12-14 04:02:08'),
	(5, 5, 100000, 'transfer', 'Bayu Pradana', '2026-12-11', 'PXxLMT8Nop4Tz6VEPXAmOG8B5GJm6f56X8qnG0gU.jpg', 'diverifikasi', NULL, '2026-12-14 04:01:57', '2026-12-11 08:59:30', '2026-12-14 04:01:57'),
	(6, 6, 100000, 'transfer', 'Bayu Pradana', '2026-12-11', 'lN4Ov8AgdEBBYj4OqzLNSABuk4JqCcPro7Cyw2hE.jpg', 'diverifikasi', NULL, '2026-12-14 04:00:46', '2026-12-11 09:06:36', '2026-12-14 04:00:46');

-- Dumping structure for table sistem_event.pendaftaran
CREATE TABLE IF NOT EXISTS `pendaftaran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `peserta_id` bigint unsigned NOT NULL,
  `kategori_id` bigint unsigned NOT NULL,
  `nomor_dada` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_bayar` enum('menunggu','lunas','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `status_racepack` enum('belum','sudah') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `racepack_diambil_at` timestamp NULL DEFAULT NULL,
  `racepack_pengambil` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kode_checkin` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `checkin_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `invoice_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invoice_url` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pendaftaran_kategori_id_nomor_dada_unique` (`kategori_id`,`nomor_dada`),
  UNIQUE KEY `pendaftaran_kode_checkin_unique` (`kode_checkin`),
  KEY `pendaftaran_peserta_id_foreign` (`peserta_id`),
  KEY `pendaftaran_invoice_id_index` (`invoice_id`),
  CONSTRAINT `pendaftaran_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_lomba` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `pendaftaran_peserta_id_foreign` FOREIGN KEY (`peserta_id`) REFERENCES `peserta` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.pendaftaran: ~7 rows (approximately)
INSERT INTO `pendaftaran` (`id`, `peserta_id`, `kategori_id`, `nomor_dada`, `status_bayar`, `status_racepack`, `racepack_diambil_at`, `racepack_pengambil`, `kode_checkin`, `checkin_at`, `created_at`, `updated_at`, `deleted_at`, `invoice_id`, `invoice_url`) VALUES
	(1, 1, 3, '2000', 'lunas', 'sudah', '2026-12-08 21:46:14', 'Agung Trylaksono', 'XMPIGRSSUQ', '2026-12-08 22:28:22', '2026-12-04 01:17:13', '2026-12-14 02:48:04', '2026-12-14 02:48:04', NULL, NULL),
	(3, 4, 2, '1002', 'lunas', 'belum', NULL, NULL, 'TSE8QH1ZKM', NULL, '2026-12-11 08:30:26', '2026-12-17 02:21:58', NULL, NULL, NULL),
	(4, 5, 2, '1000', 'lunas', 'sudah', '2026-12-15 20:16:01', 'Agus Gustian', 'GXHXKPLR8G', '2026-12-17 02:25:13', '2026-12-11 08:54:02', '2026-12-17 02:25:13', NULL, NULL, NULL),
	(5, 6, 3, '2002', 'lunas', 'belum', NULL, NULL, 'PFWHG465BN', NULL, '2026-12-11 08:59:09', '2026-12-14 04:01:57', NULL, NULL, NULL),
	(6, 4, 3, '2001', 'lunas', 'sudah', '2026-12-15 20:16:09', 'Bayu Pradana', 'CXUXDZRBYW', NULL, '2026-12-11 09:05:53', '2026-12-15 20:16:09', NULL, NULL, NULL),
	(7, 7, 4, '1500', 'lunas', 'belum', NULL, NULL, '2UKPG2GWJY', NULL, '2026-12-17 01:36:52', '2026-12-17 01:58:06', NULL, '6b23a34471b2f6e2abaa2357', 'https://checkout-staging.xendit.co/web/6b23a34471b2f6e2abaa2357'),
	(8, 8, 2, '1001', 'lunas', 'sudah', '2026-12-17 02:24:03', 'Ardi Fani', 'JKSS1AVRTE', NULL, '2026-12-17 02:17:57', '2026-12-17 02:24:03', NULL, '6b23a8d071b2f6e2abaa29fd', 'https://checkout-staging.xendit.co/web/6b23a8d071b2f6e2abaa29fd');

-- Dumping structure for table sistem_event.pengaturan
CREATE TABLE IF NOT EXISTS `pengaturan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_situs` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tiktok` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.pengaturan: ~1 rows (approximately)
INSERT INTO `pengaturan` (`id`, `nama_situs`, `tagline`, `deskripsi`, `logo`, `email`, `telepon`, `whatsapp`, `alamat`, `instagram`, `facebook`, `youtube`, `tiktok`, `created_at`, `updated_at`) VALUES
	(1, 'LariYuk', 'Langkah Pertama, Cerita Bersama.', 'LariYuk adalah platform komunitas dan informasi lari yang menghadirkan semangat bergerak bersama, mulai dari jadwal event, rute, hingga cerita di balik garis start—dengan palet biru keunguan yang tegas serta aksen hangat yang energik.', 'WCNGb4M3n9Retw4jymTG5qRQ0JPOKppl482j5tGB.jpg', 'lariyuk@gmail.com', '081546246287', '081546246287', 'Jl. Medoho Permai Kota Semarang', 'lariyuk', 'https://facebook.com@lariyuk', 'https://facebook.com@lariyuk', 'lariyuk', '2026-12-09 17:36:05', '2026-12-17 21:54:04');

-- Dumping structure for table sistem_event.peserta
CREATE TABLE IF NOT EXISTS `peserta` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('putra','putri') COLLATE utf8mb4_unicode_ci NOT NULL,
  `golongan_darah` enum('A','B','AB','O','-') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
  `kontak_darurat_nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak_darurat_telp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran_jersey` enum('XS','S','M','L','XL','XXL') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'M',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `peserta_nik_unique` (`nik`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.peserta: ~7 rows (approximately)
INSERT INTO `peserta` (`id`, `nama`, `nik`, `email`, `telepon`, `tanggal_lahir`, `jenis_kelamin`, `golongan_darah`, `kontak_darurat_nama`, `kontak_darurat_telp`, `ukuran_jersey`, `created_at`, `updated_at`) VALUES
	(1, 'Agung Trylaksono', '1234567890123456', 'agungtrylaksono32@gmail.com', '081546246287', '2003-04-28', 'putra', 'B', 'Lusi', '081546246287', 'L', '2026-12-04 01:17:13', '2026-12-04 01:17:13'),
	(2, 'Agung Try', '1324243567488444', 'agungtrylaksono03@gmail.com', '082367237383', '2000-07-28', 'putra', 'B', 'Lusi', '081546246287', 'L', '2026-12-04 01:23:51', '2026-12-04 01:23:51'),
	(4, 'Bayu Pradana', '1234567890987654', 'bayu@gmail.com', '081367289398', '2000-05-12', 'putra', 'B', 'Pradana', '089267928928', 'L', '2026-12-11 08:30:26', '2026-12-14 03:51:17'),
	(5, 'Agus Gustian', '0987654345678345', 'agus@gmail.com', '085678432123', '2004-06-05', 'putra', 'A', 'Sutiyono', '089267928928', 'S', '2026-12-11 08:54:02', '2026-12-11 08:54:02'),
	(6, 'Gundogan Ilkay', '0982459726728727', 'gundugon@gmail.com', '085678432123', '2005-02-20', 'putra', 'B', 'Wallback', '089267928928', 'M', '2026-12-11 08:59:09', '2026-12-14 03:52:59'),
	(7, 'Rizal Alfian', '3317689563728912', 'rizal@gmail.com', '081367289398', '2003-01-17', 'putra', 'A', 'audero', '085245676543', 'M', '2026-12-17 01:36:52', '2026-12-17 01:36:52'),
	(8, 'Ardi Fani', '3313478098735647', 'Ardi@gmail.com', '0981536728987', '2002-11-27', 'putra', 'A', 'Wawan', '087356276278', 'XL', '2026-12-17 02:17:57', '2026-12-17 02:17:57');

-- Dumping structure for table sistem_event.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.sessions: ~1 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('7T4ikGy4tSMJTL6KtJTL0ZAwZ2n5yiC3jeUMqVkj', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI0Q2xucEx2Z3FnRXQxaGxLeU1zZHJTY0JrY3kzMkRRdEZkOGNVUGlEIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJIb21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiMzdmMjg4ODgxNzc0YWY2OWRlYTIzNWVkZGY3ZTBmMjY0N2VkYTI3YTcwYmM4YTA5MjMyMzJlMGZjMmRmZjg2OSJ9', 1797570349);

-- Dumping structure for table sistem_event.sponsor
CREATE TABLE IF NOT EXISTS `sponsor` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendukung',
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `urutan` smallint unsigned NOT NULL DEFAULT '0',
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sponsor_event_id_foreign` (`event_id`),
  CONSTRAINT `sponsor_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.sponsor: ~3 rows (approximately)
INSERT INTO `sponsor` (`id`, `event_id`, `nama`, `tingkat`, `logo`, `website`, `urutan`, `status`, `created_at`, `updated_at`) VALUES
	(1, 12, 'Maybankk', 'utama', 'Q5hOc61QKyWNyqtkSKLyF8cGR7P4WXkRWzTtvSoK.jpg', 'https://claude.ai/new', 1, 'aktif', '2026-12-08 23:06:52', '2026-12-17 22:00:31'),
	(2, 16, 'BTN', 'utama', 'Ajbz28X2ITqjFSSr5WcD6XLwtlomWWafipOEI1dP.png', 'https://claude.ai/new', 1, 'aktif', '2026-12-16 07:05:59', '2026-12-16 07:05:59'),
	(3, 16, 'BTN', 'utama', 'Y8LcUJljHtvTZWo2gUYfdfcoAciiZD3xTw2mTY1Y.png', 'https://btn.com', 1, 'aktif', '2026-12-17 21:49:09', '2026-12-17 21:49:09');

-- Dumping structure for table sistem_event.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table sistem_event.users: ~0 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'SuperAdmin', 'superadmin@gmail.com', NULL, '$2y$12$w4vR6ULAq41LPU8Kbe70IuzTFq5eHuh4F9AEekdZu70Tcw7yPQE1a', 'admin', NULL, '2026-12-04 03:36:37', '2026-12-04 03:36:37');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
