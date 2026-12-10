# Sistem Pengumpulan Tugas

Pengumpulan tugas yang masih manual (buku tugas fisik) membuat tugas sulit ditemukan, bisa tertukar antar kelas, dan terlewat dicatat. Berdasarkan wawancara guru dan kuesioner 22 siswa, 16 siswa (72,7%) pernah mengalami tugasnya tidak ditemukan setelah dikumpulkan.

Sistem ini menyimpan tugas secara digital dan terpusat, mencatat waktu serta status pengumpulan secara otomatis, dan membantu guru memeriksa, menilai, serta merekap nilai.

## Teknologi
Bahasa yang digunakan dalam pengembangan web ini adalah PHP
Untuk database atau penyimapanan data di gunakan MySQL
Pembuatan antar muka digunakan HTML, CSS serta Bootstrap
Tools yang digunakan dalam pengembangan sistem ini ada XAMPP, VS CODE, phpMyAdmin, Github, Claude,

## Fitur
**Siswa**
- Login dan melihat daftar mata pelajaran, tugas, serta deadline
- Mengunggah tugas (PDF, DOCX, JPG, PNG)
- Melihat status dan waktu pengumpulan, serta riwayat tugas
- Melihat nilai dan catatan dari guru
- Menerima notifikasi pengingat deadline

**Guru**
- Login, membuat dan mengelola tugas per kelas dan mata pelajaran
- Melihat daftar siswa beserta status pengumpulan
- Membuka file tugas, memberi nilai dan catatan
- Melihat rekap nilai dan mengunduh laporan
- Menerima notifikasi tugas yang belum dinilai

**Admin** 
- Mengelola data akademik dan data pengguna

**Umum**
- Hak akses berdasarkan peran (role-based access control)
- Password disimpan terenkripsi (hash)
