# Sistem Pengumpulan Tugas (SIPETUG)

Pengumpulan tugas yang masih manual (buku tugas fisik) membuat tugas sulit ditemukan, bisa tertukar antar kelas, dan terlewat dicatat. Berdasarkan wawancara guru dan kuesioner 22 siswa, 16 siswa (72,7%) pernah mengalami tugasnya tidak ditemukan setelah dikumpulkan.  **SIPETUG** menyediakan alur pengumpulan tugas digital dengan pembagian hak akses berbasis peran (**Siswa**, **Guru**, dan **Admin**) serta antarmuka responsif untuk perangkat *desktop* maupun *mobile*.

Aplikasi web **Sistem Pengumpulan Tugas (SIPETUG)** dirancang untuk membantu pengelolaan pengumpulan, pemantauan status, penilaian, dan rekapitulasi tugas siswa secara digital lalu dikembangkan sebagai bagian dari proyek mata kuliah **Administrasi Digital** (Program Studi Pendidikan Teknologi Informasi, FKIP Universitas Lampung).


## Teknologi yang Digunakan

* **Backend:** PHP (native), *session* & *role-based access control*, *prepared statement* (MySQLi), perlindungan CSRF, *hash* kata sandi (`password_hash` / `password_verify`), sanitasi keluaran (`htmlspecialchars`)
* **Database:** MySQL / MariaDB (dikelola melalui phpMyAdmin)
* **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5.3.3 (via CDN)
* **Pustaka Pendukung:** SheetJS (`xlsx 0.18.5`) untuk ekspor rekap nilai ke `.xlsx` (dengan cadangan `.csv`)
* **Lingkungan & Alat Pengembangan:** XAMPP (Apache & MySQL), Visual Studio Code, Git & GitHub, Figma

## Fitur Utama

* **Autentikasi & Manajemen Akun:** *Login* berbasis peran (Siswa, Guru, Admin), registrasi akun mandiri (`daftar.php`), ubah kata sandi (`ubah_sandi.php`), serta aktivasi/penonaktifan akun.
* **Portal Siswa (`index_siswa.php`):** Melihat daftar tugas dan tenggat, mengunggah berkas jawaban (validasi ekstensi umum dokumen/gambar/arsip, ukuran maksimal 10 MB, dan catatan hingga 500 karakter), memantau status/riwayat pengumpulan, serta melihat nilai dan catatan.
* **Portal Guru (`index_guru.php`):** Membuat dan mengelola tugas per kelas/mata pelajaran, memeriksa pengumpulan siswa, memberi nilai & catatan, serta mengekspor rekap nilai ke Excel/CSV.
* **Portal Admin (`index_admin.php`):** *Overview* ringkasan pengguna, kelola data pengguna (tambah, ubah, cari, aktif/nonaktif), serta *monitoring* pengumpulan tugas.


## Petunjuk Instalasi dan Penggunaan

### 1. Prasyarat
* **XAMPP** (Apache & MySQL/MariaDB) atau *web server* lokal dengan PHP dan ekstensi MySQLi aktif.
* Peramban web modern (Google Chrome, Mozilla Firefox, atau Microsoft Edge).
* Koneksi internet (untuk memuat aset Bootstrap 5.3.3 dan SheetJS via CDN).

### 2. Langkah Instalasi (Lokal / XAMPP)

1. Clone atau salin berkas proyek ke direktori web root server lokal (contohnya pada XAMPP di Windows: `C:/xampp/htdocs/Pengumpulan_tugas`).
2. Buka XAMPP Control Panel, lalu klik Start pada modul Apache dan MySQL.
3. Buka phpMyAdmin melalui peramban di `http://localhost/phpmyadmin`, buat basis data baru (sesuaikan dengan nama basis data di `koneksi.php`, misalnya `pengumpulan_tugas`), lalu impor berkas `.sql` jika tersedia.
4. Buka `koneksi.php` dan sesuaikan pengaturan koneksi basis data (`host`, `username`, `password`, dan nama database) dengan konfigurasi lokal Anda.
5. Pastikan folder `uploads/` tersedia di direktori utama proyek dan memiliki izin tulis agar berkas tugas yang diunggah siswa dapat tersimpan dengan baik.

### 3. Cara Penggunaan

1. **Akses Aplikasi:** Buka tautan *live demo* di `https://pengumpulantugas.liveblog365.com/Pengumpulan_tugas/` (atau `http://localhost/Pengumpulan_tugas/` jika menjalankan secara lokal).
2. **Daftar atau Masuk Akun:**
   - Buat akun baru melalui `daftar.php` (untuk peran yang didukung), atau
   - Masuk menggunakan kredensial yang sesuai lalu pilih peran (Siswa, Guru, atau Admin; *dashboard* admin dapat diakses melalui `https://pengumpulantugas.liveblog365.com/Pengumpulan_tugas/admin/index.php` setelah *login* sesuai hak akses).
3. **Penggunaan Berdasarkan Peran:**
   - **Siswa:** Buka menu Tugas untuk melihat tenggat, mengisi catatan, dan mengunggah berkas jawaban (maksimal 10 MB); cek Nilai untuk melihat hasil pemeriksaan serta Akun untuk pengaturan akun/kata sandi.
   - **Guru:** Gunakan Buat Tugas untuk menyusun tugas per kelas dan mata pelajaran, Penilaian untuk memeriksa tugas dan memberi nilai/catatan, serta Rekap Excel untuk mengunduh rekapitulasi nilai.
   - **Admin:** Pantau ringkasan sistem di Overview, kelola akun pengguna di Pengguna, serta pantau progres pengumpulan di Monitoring.
4. **Keluar dari Sistem:** Klik tombol Logout (`logout.php`) pada bilah atas setelah selesai menggunakan aplikasi.

## Dokumentasi Aplikasi

Berikut beberapa tampilan antarmuka **SIPETUG** pada peramban web:

### Halaman Login
![Halaman Login SIPETUG](<img width="960" height="504" alt="image" src="https://github.com/user-attachments/assets/1a4c7412-4a55-4f3d-9c55-ee9e517833b6" />
)

### Portal Siswa — Menu Tugas
![Portal Siswa Menu Tugas](<img width="960" height="504" alt="image" src="https://github.com/user-attachments/assets/d8e5cdc1-04b7-480e-a99f-76a12d19a3ca" />
)

### Portal Guru — Dashboard
![Portal Guru Penilaian](<img width="960" height="504" alt="image" src="https://github.com/user-attachments/assets/0e56bd87-fec3-4d9c-a5d3-5e6979e7e675" />
)

### Portal Admin — Overview & Kelola Pengguna
![Portal Admin Overview](<img width="960" height="504" alt="image" src="https://github.com/user-attachments/assets/d3d3f2a6-9350-43c4-b96b-6236f66d0e0e" />)
<img width="960" height="504" alt="image" src="https://github.com/user-attachments/assets/8722d506-942b-45d4-80c5-364fb1bc42fe" />

## Tim Pengembang (Kelompok 6 — PTI25A)

- Esmoyojati (2513025021)
- Fenita Rahma (2513025025)
- Dela Nanda Sari (2513025057)
- Revan Febrian Pratama (2513025069)
