-- ============================================================
-- SEED DATA DUMMY - Aplikasi Penilaian Kinerja Guru
-- ------------------------------------------------------------
-- Import SETELAH penilaian_guru.sql (yang membuat struktur tabel):
--   mysql -u root -p penilaian_guru < seed_dummy.sql
--
-- PERINGATAN: file ini mengosongkan (TRUNCATE) semua tabel
-- terlebih dahulu, lalu mengisi data contoh. Jangan dijalankan
-- pada database yang sudah berisi data asli.
--
-- Akun demo:
--   admin : administrator / password
--   guru  : ahmad, siti, budi, dewi, rudi, aisyah / password
--
-- Semua nama, alamat, email, dan nilai di sini fiktif.
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;
SET time_zone = "+00:00";

USE `penilaian_guru`;

TRUNCATE TABLE `absensi`;
TRUNCATE TABLE `nilai`;
TRUNCATE TABLE `pelajaran`;
TRUNCATE TABLE `kelas`;
TRUNCATE TABLE `indikator`;
TRUNCATE TABLE `kompetensi`;
TRUNCATE TABLE `kriteria`;
TRUNCATE TABLE `guru`;
TRUNCATE TABLE `periode`;
TRUNCATE TABLE `sekolah`;
TRUNCATE TABLE `users`;

SET FOREIGN_KEY_CHECKS = 1;

--
-- Sekolah & periode penilaian
--

INSERT INTO `sekolah` (`id_sekolah`, `nama_sekolah`, `kepala_sekolah`) VALUES
(1, 'SMA Negeri 1 Contoh', 'Drs. H. Bambang Sutrisno, M.Pd.');

INSERT INTO `periode` (`id_periode`, `tahun_penilai`) VALUES
(1, '2026/2027'),
(2, '2025/2026');

--
-- Kompetensi & indikator penilaian
--

INSERT INTO `kompetensi` (`id_kompetensi`, `nama_kompetensi`) VALUES
(1, 'Kepribadian'),
(2, 'Sosial'),
(3, 'Profesional'),
(4, 'Pedagogi');

INSERT INTO `indikator` (`id_indikator`, `nama_indikator`, `id_kompetensi`) VALUES
(1, 'Mengenal karakteristik peserta didik', 4),
(2, 'Menguasai teori belajar dan prinsip-prinsip pembelajaran yang mendidik', 4),
(3, 'Bertindak sesuai dengan norma agama, hukum, sosial, dan kebudayaan nasional', 1),
(4, 'Menunjukkan pribadi yang dewasa dan teladan', 1),
(5, 'Bersikap inklusif, bertindak objektif, serta tidak diskriminatif', 2),
(6, 'Komunikasi dengan sesama guru, tenaga kependidikan, orang tua, peserta didik, dan masyarakat', 2),
(7, 'Penguasaan materi, struktur, konsep, dan pola pikir keilmuan yang mendukung mata pelajaran yang diampu', 3),
(8, 'Mengembangkan keprofesionalan melalui tindakan yang reflektif', 3);

INSERT INTO `kriteria` (`id_kriteria`, `nama_kriteria`) VALUES
(1, 'A (Amat Baik)'),
(2, 'B (Baik)'),
(3, 'C (Cukup)'),
(4, 'D (Kurang)');

--
-- Kelas
--

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`) VALUES
(1, 'X IPA 1'),
(2, 'X IPA 2'),
(3, 'XI IPA 1'),
(4, 'XI IPS 1'),
(5, 'XII IPA 1'),
(6, 'XII IPS 1');

--
-- Guru (id_periode 1 = 2026/2027)
--

INSERT INTO `guru` (`id_guru`, `id_periode`, `nama_guru`, `alamat`, `no_telp`, `jenis_kelamin`) VALUES
(1, 1, 'Ahmad Fauzi, S.Pd.', 'Jl. Melati No. 12, Sidoarjo', '081234567001', 'Laki-laki'),
(2, 1, 'Siti Rahmawati, S.Pd.', 'Jl. Kenanga No. 8, Sidoarjo', '081234567002', 'Perempuan'),
(3, 1, 'Budi Santoso, M.Pd.', 'Jl. Anggrek No. 21, Sidoarjo', '081234567003', 'Laki-laki'),
(4, 1, 'Dewi Lestari, S.Kom.', 'Jl. Mawar No. 5, Sidoarjo', '081234567004', 'Perempuan'),
(5, 1, 'Rudi Hartono, S.Pd.', 'Jl. Dahlia No. 17, Sidoarjo', '081234567005', 'Laki-laki'),
(6, 1, 'Nur Aisyah, S.Pd.', 'Jl. Flamboyan No. 3, Sidoarjo', '081234567006', 'Perempuan');

--
-- Akun users
-- password -> administrator dan semua akun guru
--

INSERT INTO `users` (`id_users`, `id_guru`, `nama_lengkap`, `username`, `password`, `email`, `role_id`, `set_active`) VALUES
(1, NULL, 'Administrator', 'administrator', '$2y$10$T6ZeVbu5na.DVwIZla62d.ioJlfYPPBNslZAv87Prlyi..xE3TkeW', 'admin@example.com', 'admin', '1'),
(2, '1', 'Ahmad Fauzi, S.Pd.', 'ahmad', '$2y$10$T6ZeVbu5na.DVwIZla62d.ioJlfYPPBNslZAv87Prlyi..xE3TkeW', 'ahmad@example.com', 'guru', '1'),
(3, '2', 'Siti Rahmawati, S.Pd.', 'siti', '$2y$10$T6ZeVbu5na.DVwIZla62d.ioJlfYPPBNslZAv87Prlyi..xE3TkeW', 'siti@example.com', 'guru', '1'),
(4, '3', 'Budi Santoso, M.Pd.', 'budi', '$2y$10$T6ZeVbu5na.DVwIZla62d.ioJlfYPPBNslZAv87Prlyi..xE3TkeW', 'budi@example.com', 'guru', '1'),
(5, '4', 'Dewi Lestari, S.Kom.', 'dewi', '$2y$10$T6ZeVbu5na.DVwIZla62d.ioJlfYPPBNslZAv87Prlyi..xE3TkeW', 'dewi@example.com', 'guru', '1'),
(6, '5', 'Rudi Hartono, S.Pd.', 'rudi', '$2y$10$T6ZeVbu5na.DVwIZla62d.ioJlfYPPBNslZAv87Prlyi..xE3TkeW', 'rudi@example.com', 'guru', '1'),
(7, '6', 'Nur Aisyah, S.Pd.', 'aisyah', '$2y$10$T6ZeVbu5na.DVwIZla62d.ioJlfYPPBNslZAv87Prlyi..xE3TkeW', 'aisyah@example.com', 'guru', '1');

--
-- Mata pelajaran yang diampu
--

INSERT INTO `pelajaran` (`id_pelajaran`, `id_guru`, `nama_pelajaran`) VALUES
(1, 1, 'Matematika'),
(2, 2, 'Bahasa Indonesia'),
(3, 3, 'Fisika'),
(4, 4, 'Informatika'),
(5, 5, 'Sejarah'),
(6, 6, 'Bahasa Inggris');

--
-- Hasil penilaian: 6 guru x 8 indikator
--

INSERT INTO `nilai` (`id_nilai`, `id_periode`, `id_guru`, `id_kriteria`, `id_indikator`, `nilai`) VALUES
(1, 1, 1, 1, 1, 85),
(2, 1, 1, 1, 2, 90),
(3, 1, 1, 1, 3, 87),
(4, 1, 1, 1, 4, 92),
(5, 1, 1, 1, 5, 88),
(6, 1, 1, 1, 6, 89),
(7, 1, 1, 1, 7, 86),
(8, 1, 1, 1, 8, 91),
(9, 1, 2, 1, 1, 86),
(10, 1, 2, 1, 2, 91),
(11, 1, 2, 1, 3, 88),
(12, 1, 2, 1, 4, 93),
(13, 1, 2, 1, 5, 89),
(14, 1, 2, 1, 6, 90),
(15, 1, 2, 1, 7, 87),
(16, 1, 2, 1, 8, 92),
(17, 1, 3, 1, 1, 87),
(18, 1, 3, 1, 2, 92),
(19, 1, 3, 1, 3, 89),
(20, 1, 3, 1, 4, 94),
(21, 1, 3, 1, 5, 90),
(22, 1, 3, 1, 6, 91),
(23, 1, 3, 1, 7, 88),
(24, 1, 3, 1, 8, 93),
(25, 1, 4, 1, 1, 88),
(26, 1, 4, 1, 2, 93),
(27, 1, 4, 1, 3, 90),
(28, 1, 4, 1, 4, 95),
(29, 1, 4, 1, 5, 91),
(30, 1, 4, 1, 6, 92),
(31, 1, 4, 1, 7, 89),
(32, 1, 4, 1, 8, 94),
(33, 1, 5, 1, 1, 89),
(34, 1, 5, 1, 2, 94),
(35, 1, 5, 1, 3, 91),
(36, 1, 5, 1, 4, 96),
(37, 1, 5, 1, 5, 92),
(38, 1, 5, 1, 6, 93),
(39, 1, 5, 1, 7, 90),
(40, 1, 5, 1, 8, 95),
(41, 1, 6, 1, 1, 90),
(42, 1, 6, 1, 2, 95),
(43, 1, 6, 1, 3, 92),
(44, 1, 6, 1, 4, 97),
(45, 1, 6, 1, 5, 93),
(46, 1, 6, 1, 6, 94),
(47, 1, 6, 1, 7, 91),
(48, 1, 6, 1, 8, 96);

--
-- Absensi
-- status: 1 = hadir, 3 = izin, 4 = sakit
--

INSERT INTO `absensi` (`id_absensi`, `id_users`, `jam_masuk`, `jam_pulang`, `tgl_masuk`, `tgl_keluar`, `tgl`, `keterangan`, `bukti`, `status`) VALUES
(1, 2, '07:02:11', '15:31:40', '', '', '2026-11-30', '', NULL, 1),
(2, 3, '06:58:45', '15:30:05', '', '', '2026-11-30', '', NULL, 1),
(3, 4, '07:15:02', '15:32:18', '', '', '2026-11-30', 'Terlambat 15 menit', NULL, 1),
(4, 5, '07:01:33', '15:29:57', '', '', '2026-12-01', '', NULL, 1),
(5, 6, '06:55:20', '15:30:12', '', '', '2026-12-01', '', NULL, 1),
(6, 2, '07:04:08', '15:33:44', '', '', '2026-12-02', '', NULL, 1),
(7, 3, '', '', '2026-12-02', '2026-12-02', '2026-12-02', 'Izin keperluan keluarga', NULL, 3),
(8, 7, '', '', '2026-12-02', '2026-12-03', '2026-12-02', 'Sakit demam', NULL, 4);