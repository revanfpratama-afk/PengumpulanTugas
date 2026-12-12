# Sistem Pengumpulan Tugas (SIPETUG)

Pengumpulan tugas yang masih manual (buku tugas fisik) membuat tugas sulit ditemukan, bisa tertukar antar kelas, dan terlewat dicatat. Berdasarkan wawancara guru dan kuesioner 22 siswa, 16 siswa (72,7%) pernah mengalami tugasnya tidak ditemukan setelah dikumpulkan.  **SIPETUG** menyediakan alur pengumpulan tugas digital dengan pembagian hak akses berbasis peran (**Siswa**, **Guru**, dan **Admin**) serta antarmuka responsif untuk perangkat *desktop* maupun *mobile*.

Aplikasi web **Sistem Pengumpulan Tugas (SIPETUG)** dirancang untuk membantu pengelolaan pengumpulan, pemantauan status, penilaian, dan rekapitulasi tugas siswa secara digital lalu dikembangkan sebagai bagian dari proyek mata kuliah **Administrasi Digital** (Program Studi Pendidikan Teknologi Informasi, FKIP Universitas Lampung).

## Tautan Live Demo

Aplikasi dapat diakses secara publik melalui: [https://pengumpulantugas.liveblog365.com/Pengumpulan_tugas/index.php](https://pengumpulantugas.liveblog365.com/Pengumpulan_tugas/index.php)

## Akun Demo

| Peran | NISN / Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- |
| **Siswa** | `12345` | `3` | Bisa daftar akun sendiri |
| **Guru** | `nanda@gmail.com` | `1` | Bisa daftar akun sendiri |
| **Admin** | `admin@gmail` | `2` | Akun pengelola sistem |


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

### Cara Penggunaan

1. **Akses Aplikasi:** Buka [https://pengumpulantugas.liveblog365.com/Pengumpulan_tugas/index.php](https://pengumpulantugas.liveblog365.com/Pengumpulan_tugas/index.php) pada peramban web (atau `http://localhost/Pengumpulan_tugas/index.php` jika menjalankan secara lokal).
2. **Daftar atau Masuk Akun:**
   - Buat akun baru melalui `daftar.php` (untuk peran yang didukung), atau
   - Masuk menggunakan kredensial yang sesuai lalu pilih peran (**Siswa**, **Guru**, atau **Admin**).
3. **Penggunaan Berdasarkan Peran:**
   - **Siswa:** Buka menu **Tugas** untuk melihat tenggat, mengisi catatan, dan mengunggah berkas jawaban (maksimal 10 MB); cek **Nilai** untuk melihat hasil pemeriksaan serta **Akun** untuk pengaturan akun/kata sandi.
   - **Guru:** Gunakan **Buat Tugas** untuk menyusun tugas per kelas dan mata pelajaran, **Penilaian** untuk memeriksa tugas dan memberi nilai/catatan, serta **Rekap Excel** untuk mengunduh rekapitulasi nilai.
   - **Admin:** Pantau ringkasan sistem di **Overview**, kelola akun pengguna di **Pengguna**, serta pantau progres pengumpulan di **Monitoring**.
4. **Keluar dari Sistem:** Klik tombol **Logout** (`logout.php`) pada bilah atas setelah selesai menggunakan aplikasi.


## Dokumentasi Aplikasi

Berikut beberapa tampilan antarmuka **SIPETUG** pada peramban web:

### Halaman Login
<img width="846" height="419" alt="Cuplikan layar 2026-12-12 005222" src="https://github.com/user-attachments/assets/5fc7e714-796b-418a-a283-b5bf55274e6d" />


### Portal Siswa — Menu Tugas
<img width="946" height="473" alt="image" src="https://github.com/user-attachments/assets/ba42bd93-97a0-4896-9bf4-df7f307999c4" />



### Portal Guru — Dashboard
<img width="836" height="419" alt="image" src="https://github.com/user-attachments/assets/3d1bf54a-6374-49c3-b69f-4d54122a0fe4" />



### Portal Admin — Overview & Kelola Pengguna
<img width="845" height="419" alt="image" src="https://github.com/user-attachments/assets/adf14c9d-593b-491d-9923-be23d3d8e1fe" />

<img width="844" height="419" alt="image" src="https://github.com/user-attachments/assets/59d706f6-eed5-4988-a4ec-2d69d2de3bc5" />


## Tim Pengembang (Kelompok 6 — PTI25A)

- Esmoyojati (2513025021)
- Fenita Rahma (2513025025)
- Dela Nanda Sari (2513025057)
- Revan Febrian Pratama (2513025069)
