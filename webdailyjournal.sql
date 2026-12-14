-- Schema & seed data for My Daily Journal (database: webdailyjournal)
CREATE DATABASE IF NOT EXISTS `webdailyjournal`;
USE `webdailyjournal`;

CREATE TABLE IF NOT EXISTS `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `user` (`id`, `username`, `password`) VALUES
(1, 'admin', 'e10adc3949ba59abbe56e057f20f883e');

CREATE TABLE IF NOT EXISTS `article` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` text DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `article` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `username`) VALUES
(1, 'Perpustakaan Kampus', 'Perpustakaan menjadi tempat yang tenang untuk membaca buku, mencari referensi tugas akhir, dan menyelesaikan jurnal harian dengan suasana yang nyaman.', 'article1.jpg', '2025-12-04 08:44:15', 'admin'),
(2, 'Ruang Kelas', 'Suasana perkuliahan interaktif di ruang kelas bersama dosen dan rekan-rekan mahasiswa dalam mendalami materi pemrograman web.', 'article2.jpg', '2025-12-04 08:44:15', 'admin'),
(3, 'Kelompok Belajar', 'Belajar bersama dan berkolaborasi memecahkan studi kasus coding serta berbagi wawasan baru dalam pengembangan proyek digital.', 'article3.jpg', '2025-12-04 08:44:15', 'admin'),
(4, 'Laboratorium Komputer', 'Sesi praktikum intensif di lab komputer untuk menguji kode dan merancang antarmuka web modern yang responsif.', 'article4.jpg', '2025-12-04 08:44:15', 'admin'),
(5, 'Diskusi Santai', 'Menghabiskan waktu istirahat sambil berdiskusi ringan mengenai ide-ide kreatif dan teknologi masa depan bersama sahabat.', 'article5.jpg', '2025-12-04 08:44:15', 'admin');
