<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
$role_halaman = 'siswa';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role_halaman) {
    header("Location: ../login.php");
    exit;
}
$user = $_SESSION['user'];

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// Batas ketuntasan (KKM)
$kkm = 75;

// Data tugas contoh (nanti bisa diganti dengan data dari database)
$tugas = [
    [
        'kode' => 't1', 'judul' => 'Tugas 1: Diagram Use Case UML', 'matkul' => 'Rekayasa Perangkat Lunak', 'guru' => 'R. Pratama',
        'status' => 'belum', 'tenggat' => '25 Nov 2026, 23:59', 'dikirim' => '', 'nilai' => null, 'tgl_nilai' => '', 'catatan' => '',
        'deskripsi' => "1. Identifikasi minimal 3 aktor utama (Siswa, Guru, Admin).\n2. Gambarkan relasi <<include>> dan <<extend>>.\n3. Ekspor dalam format PDF atau PNG.",
        'lampiran' => ['nama' => 'Panduan_Diagram_UML.pdf', 'ukuran' => '1.2 MB'], 'berkas' => null, 'catatan_siswa' => '',
    ],
    [
        'kode' => 't2', 'judul' => 'Normalisasi Tabel 3NF', 'matkul' => 'Basis Data', 'guru' => 'S. Wulandari',
        'status' => 'belum', 'tenggat' => '28 Nov 2026, 17:00', 'dikirim' => '', 'nilai' => null, 'tgl_nilai' => '', 'catatan' => '',
        'deskripsi' => "Normalisasikan tabel transaksi penjualan hingga bentuk 3NF.\nSertakan langkah 1NF, 2NF, dan 3NF beserta alasannya.\nKumpulkan dalam satu berkas PDF.",
        'lampiran' => null, 'berkas' => null, 'catatan_siswa' => '',
    ],
    [
        'kode' => 't3', 'judul' => 'Latihan Query SQL', 'matkul' => 'Basis Data', 'guru' => 'S. Wulandari',
        'status' => 'belum', 'tenggat' => '30 Nov 2026, 23:59', 'dikirim' => '', 'nilai' => null, 'tgl_nilai' => '', 'catatan' => '',
        'deskripsi' => "Kerjakan 10 soal query SQL pada lembar latihan (SELECT, JOIN, GROUP BY).\nTuliskan query beserta hasilnya, lalu kumpulkan dalam format PDF.",
        'lampiran' => ['nama' => 'Lembar_Latihan_SQL.pdf', 'ukuran' => '0.8 MB'], 'berkas' => null, 'catatan_siswa' => '',
    ],
    [
        'kode' => 't4', 'judul' => 'Laporan Wireframe Mobile', 'matkul' => 'Desain Antarmuka', 'guru' => 'R. Pratama',
        'status' => 'dikumpul', 'tenggat' => '24 Nov 2026, 23:59', 'dikirim' => '23 Nov 2026, 19:12', 'nilai' => null, 'tgl_nilai' => '', 'catatan' => '',
        'deskripsi' => "Buat wireframe aplikasi mobile minimal 5 layar dan kumpulkan dalam satu berkas PDF.",
        'lampiran' => null, 'berkas' => ['nama' => 'Laporan_Wireframe_Mobile.pdf', 'ukuran' => '1.4 MB', 'ada' => false], 'catatan_siswa' => '',
    ],
    [
        'kode' => 't5', 'judul' => 'Poster Digital Kampanye', 'matkul' => 'Desain Antarmuka', 'guru' => 'R. Pratama',
        'status' => 'dikumpul', 'tenggat' => '23 Nov 2026, 23:59', 'dikirim' => '22 Nov 2026, 09:40', 'nilai' => null, 'tgl_nilai' => '', 'catatan' => '',
        'deskripsi' => "Rancang poster digital untuk kampanye sekolah (ukuran A3). Ekspor ke PNG atau PDF.",
        'lampiran' => null, 'berkas' => ['nama' => 'Poster_Kampanye.png', 'ukuran' => '2.3 MB', 'ada' => false], 'catatan_siswa' => '',
    ],
    [
        'kode' => 't6', 'judul' => 'Kuis Flowchart Algoritma', 'matkul' => 'Pemrograman Dasar', 'guru' => 'A. Wijaya',
        'status' => 'dinilai', 'tenggat' => '20 Nov 2026, 23:59', 'dikirim' => '19 Nov 2026, 10:05', 'nilai' => 88, 'tgl_nilai' => '21 Nov 2026',
        'catatan' => 'Flowchart sudah rapi dan alurnya benar. Perhatikan simbol keputusan agar selalu punya dua cabang.',
        'deskripsi' => "Gambarkan flowchart untuk algoritma menentukan bilangan prima.",
        'lampiran' => null, 'berkas' => null, 'catatan_siswa' => '',
    ],
    [
        'kode' => 't7', 'judul' => 'Latihan Pseudocode', 'matkul' => 'Pemrograman Dasar', 'guru' => 'A. Wijaya',
        'status' => 'dinilai', 'tenggat' => '13 Nov 2026, 23:59', 'dikirim' => '12 Nov 2026, 15:30', 'nilai' => 92, 'tgl_nilai' => '14 Nov 2026',
        'catatan' => 'Logika sangat baik dan penulisan pseudocode konsisten. Pertahankan.',
        'deskripsi' => "Tulis pseudocode untuk program kalkulator sederhana (tambah, kurang, kali, bagi).",
        'lampiran' => null, 'berkas' => null, 'catatan_siswa' => '',
    ],
    [
        'kode' => 't8', 'judul' => 'Tugas Class Diagram', 'matkul' => 'Rekayasa Perangkat Lunak', 'guru' => 'R. Pratama',
        'status' => 'dinilai', 'tenggat' => '6 Nov 2026, 23:59', 'dikirim' => '5 Nov 2026, 20:15', 'nilai' => 85, 'tgl_nilai' => '8 Nov 2026',
        'catatan' => 'Relasi antar kelas sudah benar, tetapi multiplicity pada beberapa relasi belum dituliskan.',
        'deskripsi' => "Buat class diagram untuk sistem perpustakaan sekolah.",
        'lampiran' => null, 'berkas' => null, 'catatan_siswa' => '',
    ],
    [
        'kode' => 't9', 'judul' => 'Praktikum HTML & CSS', 'matkul' => 'Desain Antarmuka', 'guru' => 'R. Pratama',
        'status' => 'dinilai', 'tenggat' => '30 Okt 2026, 23:59', 'dikirim' => '29 Okt 2026, 11:20', 'nilai' => 90, 'tgl_nilai' => '1 Nov 2026',
        'catatan' => 'Tampilan rapi dan responsif. Tambahkan komentar pada bagian kode yang kompleks.',
        'deskripsi' => "Buat halaman profil pribadi menggunakan HTML dan CSS.",
        'lampiran' => null, 'berkas' => null, 'catatan_siswa' => '',
    ],
];

/* ---------- Pengumpulan berkas (tersimpan di database dan folder uploads) ---------- */
mysqli_report(MYSQLI_REPORT_OFF);
require_once __DIR__ . '/../koneksi.php';

$uid          = (int)$user['id_user'];
$daftar_kode  = array_column($tugas, 'kode');
$dir_upload   = dirname(__DIR__) . '/uploads/pengumpulan';
$maks_mb      = 10;
$ekstensi_ok  = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'png', 'jpg', 'jpeg', 'zip'];
$bln          = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS pengumpulan_siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    kode_tugas VARCHAR(20) NOT NULL,
    nama_asli VARCHAR(255) NOT NULL,
    nama_simpan VARCHAR(255) NOT NULL,
    ukuran INT NOT NULL DEFAULT 0,
    catatan TEXT NULL,
    waktu_kirim DATETIME NOT NULL,
    UNIQUE KEY satu_kumpul (id_user, kode_tugas)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

function tgl_indo($waktu) {
    global $bln;
    $t = strtotime($waktu);
    return (int)date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y, H:i', $t);
}
function ukuran_teks($b) {
    $b = (int)$b;
    if ($b >= 1048576) {
        return number_format($b / 1048576, 1) . ' MB';
    }
    return max(1, (int)round($b / 1024)) . ' KB';
}
function siapkan_folder($dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $ht = $dir . '/.htaccess';
    if (!file_exists($ht)) {
        file_put_contents($ht, "Require all denied\n");
    }
}

// Token CSRF dan pesan sekali tampil
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf'];

function flash($tipe, $pesan, $kode = '') {
    global $daftar_kode;
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
    $url = 'index.php' . (in_array($kode, $daftar_kode, true) ? '?t=' . urlencode($kode) : '');
    header("Location: $url");
    exit;
}

// Unduh berkas milik sendiri
if (isset($_GET['unduh'])) {
    $kode = (string)$_GET['unduh'];
    $stmt = mysqli_prepare($koneksi, "SELECT nama_asli, nama_simpan FROM pengumpulan_siswa WHERE id_user = ? AND kode_tugas = ?");
    mysqli_stmt_bind_param($stmt, "is", $uid, $kode);
    mysqli_stmt_execute($stmt);
    $r = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    $path = $r ? $dir_upload . '/' . basename($r['nama_simpan']) : '';
    if ($r && is_file($path)) {
        header('Content-Type: application/octet-stream');
        header("Content-Disposition: attachment; filename*=UTF-8''" . rawurlencode($r['nama_asli']));
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }
    http_response_code(404);
    exit('Berkas tidak ditemukan.');
}

// Kumpulkan atau ganti berkas
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = (string)($_POST['kode_tugas'] ?? '');

    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], (string)$_POST['csrf'])) {
        flash('danger', 'Sesi formulir tidak valid, muat ulang halaman lalu coba lagi.', $kode);
    }

    $dipilih = null;
    foreach ($tugas as $t) {
        if ($t['kode'] === $kode) {
            $dipilih = $t;
        }
    }
    if (!$dipilih) {
        flash('danger', 'Tugas tidak ditemukan.');
    }
    if ($dipilih['status'] === 'dinilai') {
        flash('warning', 'Tugas ini sudah dinilai, berkas tidak bisa diganti.', $kode);
    }

    $f = $_FILES['berkas'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        flash('danger', 'Pilih berkas terlebih dahulu!', $kode);
    }
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
        flash('danger', 'Ukuran berkas terlalu besar. Maksimal ' . $maks_mb . ' MB.', $kode);
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        flash('danger', 'Unggah gagal (kode ' . (int)$f['error'] . '), coba lagi.', $kode);
    }
    if ($f['size'] > $maks_mb * 1024 * 1024) {
        flash('danger', 'Ukuran berkas terlalu besar. Maksimal ' . $maks_mb . ' MB.', $kode);
    }
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $ekstensi_ok, true)) {
        flash('danger', 'Format berkas tidak didukung. Gunakan ' . strtoupper(implode(', ', $ekstensi_ok)) . '.', $kode);
    }
    if (!is_uploaded_file($f['tmp_name'])) {
        flash('danger', 'Berkas tidak valid.', $kode);
    }

    siapkan_folder($dir_upload);
    $nama_simpan = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir_upload . '/' . $nama_simpan)) {
        flash('danger', 'Gagal menyimpan berkas di server. Pastikan folder uploads bisa ditulis.', $kode);
    }

    $nama_asli = mb_substr(preg_replace('/[^\p{L}\p{N}\s._()\-]/u', '_', basename($f['name'])), 0, 200);
    $catatan   = mb_substr(trim((string)($_POST['catatan'] ?? '')), 0, 500);
    $ukuran    = (int)$f['size'];
    $waktu     = date('Y-m-d H:i:s');

    // Sudah pernah mengumpulkan? Kalau ya, ganti berkas lamanya
    $cek = mysqli_prepare($koneksi, "SELECT nama_simpan FROM pengumpulan_siswa WHERE id_user = ? AND kode_tugas = ?");
    mysqli_stmt_bind_param($cek, "is", $uid, $kode);
    mysqli_stmt_execute($cek);
    $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));

    if ($lama) {
        $stmt = mysqli_prepare($koneksi,
            "UPDATE pengumpulan_siswa SET nama_asli = ?, nama_simpan = ?, ukuran = ?, catatan = ?, waktu_kirim = ?
             WHERE id_user = ? AND kode_tugas = ?");
        mysqli_stmt_bind_param($stmt, "ssissis", $nama_asli, $nama_simpan, $ukuran, $catatan, $waktu, $uid, $kode);
    } else {
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO pengumpulan_siswa (id_user, kode_tugas, nama_asli, nama_simpan, ukuran, catatan, waktu_kirim)
             VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isssiss", $uid, $kode, $nama_asli, $nama_simpan, $ukuran, $catatan, $waktu);
    }

    if (!mysqli_stmt_execute($stmt)) {
        @unlink($dir_upload . '/' . $nama_simpan);
        flash('danger', 'Gagal menyimpan data pengumpulan: ' . mysqli_stmt_error($stmt), $kode);
    }
    if ($lama) {
        @unlink($dir_upload . '/' . basename($lama['nama_simpan']));
    }
    flash('success', $lama ? 'Berkas berhasil diganti.' : 'Tugas berhasil dikumpulkan.', $kode);
}

// Gabungkan data pengumpulan milik siswa ke daftar tugas
$rekam = [];
$stmt = mysqli_prepare($koneksi, "SELECT kode_tugas, nama_asli, ukuran, catatan, waktu_kirim FROM pengumpulan_siswa WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $uid);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
while ($r = mysqli_fetch_assoc($hasil)) {
    $rekam[$r['kode_tugas']] = $r;
}
foreach ($tugas as $i => $t) {
    if ($t['status'] !== 'dinilai' && isset($rekam[$t['kode']])) {
        $r = $rekam[$t['kode']];
        $tugas[$i]['status']        = 'dikumpul';
        $tugas[$i]['dikirim']       = tgl_indo($r['waktu_kirim']);
        $tugas[$i]['berkas']        = ['nama' => $r['nama_asli'], 'ukuran' => ukuran_teks($r['ukuran']), 'ada' => true];
        $tugas[$i]['catatan_siswa'] = (string)$r['catatan'];
    }
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$buka_kode = (isset($_GET['t']) && in_array((string)$_GET['t'], $daftar_kode, true)) ? (string)$_GET['t'] : '';

// Inisial untuk avatar (Dela Nanda Sari -> DNS)
$kata = preg_split('/\s+/', trim($user['nama']));
$inisial = '';
foreach (array_slice($kata, 0, 3) as $kt) {
    $inisial .= mb_strtoupper(mb_substr($kt, 0, 1));
}
$kelas_siswa = !empty($user['kelas']) ? $user['kelas'] : '';
$keterangan  = 'Siswa' . ($kelas_siswa !== '' ? ' • ' . $kelas_siswa : '');

$id_pengguna = !empty($user['nisn'])
    ? $user['nisn']
    : 'ID-' . str_pad($user['id_user'], 4, '0', STR_PAD_LEFT);
$th = (int)date('Y');
$tahun_ajaran = ((int)date('n') >= 7) ? $th . '/' . ($th + 1) : ($th - 1) . '/' . $th;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Siswa - SIPETUG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --biru: #0038b0; --kuning: #ffc928; }
        body  { background: #f8f9fc; }
        .mono { font-family: ui-monospace, SFMono-Regular, Consolas, "Courier New", monospace; }

        /* Layout */
        .layout  { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; flex-shrink: 0; background: #fff; border-right: 1px solid #dee2e6;
                   display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh; }
        .brand   { display: flex; align-items: center; gap: .75rem; padding: 1.25rem; border-bottom: 1px solid #dee2e6; }
        .logo-kecil { width: 52px; height: 52px; background: var(--biru); color: var(--kuning);
                      border: 2px solid #b8860b; border-radius: 8px; font-size: 1.4rem; }
        .menu    { padding: 1rem; flex: 1; overflow-y: auto; }
        .side-link { display: flex; align-items: center; gap: .75rem; width: 100%; padding: .75rem 1rem;
                     margin-bottom: .5rem; border: 0; border-radius: .5rem; background: none;
                     font-weight: 600; color: #212529; text-align: left; }
        .side-link:hover  { background: #f1f3f9; }
        .side-link.active { background: var(--biru); color: #fff; }
        .profil-side { display: flex; align-items: center; gap: .75rem; padding: 1rem 1.25rem; border-top: 1px solid #dee2e6; }
        .avatar-kecil { width: 40px; height: 40px; border-radius: 50%; background: var(--kuning); color: #3d2f00;
                        border: 2px solid #b8860b; font-size: .7rem; font-weight: 700; flex-shrink: 0; }

        .utama   { flex: 1; min-width: 0; }
        .header-utama { display: flex; justify-content: space-between; align-items: center; gap: 1rem;
                        padding: 1.1rem 2rem; background: #fff; border-bottom: 1px solid #dee2e6; }
        .konten  { padding: 2rem; }

        .lonceng { border: 1px solid #ced4da; border-radius: .5rem; padding: .5rem .85rem; background: #fff; }
        .lonceng .angka { background: var(--kuning); color: #3d2f00; border-radius: .3rem; padding: 0 .45rem; margin-left: .4rem; font-weight: 600; }

        /* Kartu ringkasan */
        .stat-card  { background: #fff; border: 1px solid #ced4da; border-radius: .5rem; padding: 1.25rem 1.5rem; height: 100%; }
        .stat-angka { font-size: 2rem; font-weight: 700; line-height: 1.1; }

        /* Filter */
        .filter-wrap { display: inline-flex; flex-wrap: wrap; background: #eef0f8; border: 1px solid #ced4e6;
                       border-radius: .5rem; padding: .35rem; }
        .filter-btn  { border: 0; background: none; padding: .55rem 1.4rem; border-radius: .4rem; font-weight: 600; }
        .filter-btn.active { background: var(--biru); color: #fff; }

        /* Kartu tugas */
        .kartu { position: relative; width: 100%; height: 100%; text-align: left; background: #fff;
                 border: 1px solid #ced4da; border-radius: .5rem; padding: 1.25rem; }
        .kartu.tebal { border-color: #212529; }
        .kartu:hover { box-shadow: 0 .25rem .75rem rgba(0,0,0,.12); }
        .kartu .panah { position: absolute; top: 1rem; right: 1.25rem; font-weight: 700; }
        .kartu .judul { font-size: 1.2rem; font-weight: 600; margin: .6rem 0 .4rem; }
        .kartu .footer-kartu { border-top: 1px solid #ced4da; margin-top: 1rem; padding-top: .85rem; font-size: .9rem; }
        .badge-status { display: inline-block; padding: .2rem .6rem; border-radius: .3rem; font-size: .85rem; }
        .badge-kuning { background: var(--kuning); color: #3d2f00; }
        .badge-biru   { background: var(--biru);   color: #fff; }

        .btn-biru  { background: var(--biru); border-color: var(--biru); color: #fff; font-weight: 600; }
        .btn-biru:hover { background: #002d8f; color: #fff; }
        .btn-kembali { width: 40px; height: 40px; border: 1px solid #212529; border-radius: .4rem; background: #fff;
                       font-size: 1.1rem; line-height: 1; }
        .btn-kembali:hover { background: #f1f3f9; }

        /* Detail tugas & pengumpulan */
        .lampiran { display: flex; align-items: center; gap: .85rem; padding: .85rem 1rem; cursor: pointer;
                    background: #eef0fb; border: 1px solid #d5d9ee; border-radius: .4rem; }
        .lampiran:hover { background: #e4e8f8; }
        .lampiran .ikon { color: var(--biru); font-size: 1.2rem; }
        .lampiran-box { display: flex; align-items: center; gap: .85rem; padding: .85rem 1rem;
                        background: #f6f7fb; border: 1px solid #d5d9ee; border-radius: .4rem; }
        .lampiran-box .ikon { color: var(--biru); font-size: 1.2rem; }

        /* Halaman Nilai */
        .kartu-nilai { background: #fff; border: 1px solid #ced4da; border-radius: .5rem; }
        .tabel-nilai { background: #fff; border: 1px solid #212529; border-radius: .5rem; overflow: hidden; }
        .tabel-nilai thead { --bs-table-bg: #eef0fb; }
        .tabel-nilai thead th { font-size: .8rem; font-weight: 600; border-bottom: 1px solid #ced4da; padding: .75rem 1.1rem; }
        .tabel-nilai tbody td { padding: .8rem 1.1rem; border-color: #ced4da; }
        .chip-nilai { display: inline-block; border-radius: .25rem; padding: .1rem .6rem; font-size: .85rem; font-weight: 600; white-space: nowrap; }
        .chip-lulus  { background: var(--biru);   color: #fff; }
        .chip-remed  { background: var(--kuning); color: #3d2f00; }
        .progress { height: 8px; border: 1px solid #adb5bd; background: #fff; }
        .progress-bar { background: var(--biru); }
        .btn-garis { background: #fff; border: 1px solid #adb5bd; color: #212529; font-weight: 600; }
        .btn-garis:hover { background: #f1f3f9; }

        /* Halaman Akun */
        .avatar { width: 96px; height: 96px; border-radius: 50%; background: var(--biru); color: #fff;
                  font-size: 1.9rem; font-weight: 700; border: 3px solid var(--kuning); }
        .kartu-akun { background: #fff; border: 1px solid #ced4da; border-radius: .5rem; overflow: hidden; }
        .kartu-akun.tebal { border-color: #212529; }
        .pill-peran { display: inline-block; border: 1px solid #212529; border-radius: .3rem;
                      padding: .15rem .75rem; background: #f1f3f9; }
        .baris-info { display: flex; justify-content: space-between; align-items: center; gap: 1rem;
                      padding: 1.1rem 1.4rem; border-bottom: 1px solid #ced4da; }
        .baris-info:last-child { border-bottom: 0; }
        .baris-set { display: flex; justify-content: space-between; align-items: center; gap: 1rem;
                     width: 100%; padding: 1.1rem 1.4rem; border: 0; border-bottom: 1px solid #ced4da;
                     background: #fff; text-align: left; font-weight: 500; }
        .baris-set:last-child { border-bottom: 0; }
        .baris-set:hover { background: #f1f3f9; }
        .btn-keluar { display: block; width: 100%; background: #fff; border: 2px solid #212529; border-radius: .4rem;
                      padding: .8rem; font-weight: 600; text-align: center; color: #212529; text-decoration: none; }
        .btn-keluar:hover { background: #f1f3f9; color: #212529; }

        @media (max-width: 768px) {
            .layout  { flex-direction: column; }
            .sidebar { width: 100%; position: static; height: auto; border-right: 0; border-bottom: 1px solid #dee2e6; }
            .menu    { display: flex; flex-wrap: wrap; gap: .5rem; padding: .75rem; flex: none; }
            .side-link { width: auto; margin-bottom: 0; padding: .5rem .8rem; }
            .profil-side { display: none; }
            .header-utama, .konten { padding: 1.1rem; }
        }
    </style>
</head>
<body>
<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <div class="logo-kecil d-flex align-items-center justify-content-center">📋</div>
            <div>
                <div class="fw-bold fs-5 lh-1">SIPETUG</div>
                <div class="small text-secondary mono">Portal Siswa</div>
            </div>
        </div>
        <nav class="menu">
            <button type="button" class="side-link active" data-seksi="tugas">📋 Tugas</button>
            <button type="button" class="side-link" data-seksi="nilai">📝 Nilai</button>
            <button type="button" class="side-link" data-seksi="akun">👤 Akun</button>
        </nav>
        <div class="profil-side">
            <div class="avatar-kecil d-flex align-items-center justify-content-center"><?php echo e($inisial); ?></div>
            <div class="overflow-hidden">
                <div class="fw-semibold text-truncate"><?php echo e($user['nama']); ?></div>
                <div class="small text-secondary mono text-truncate"><?php echo e($keterangan); ?></div>
            </div>
        </div>
    </aside>

    <div class="utama">
        <header class="header-utama">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn-kembali d-none" id="btnKembali" title="Kembali">←</button>
                <h4 class="fw-bold mb-0" id="judulHalaman">Daftar Tugas</h4>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="small d-none d-sm-inline"><?php echo e($user['nama']); ?></span>
                <span class="lonceng" title="Tugas yang belum dikumpul">🔔<span class="angka" id="angkaLonceng">0</span></span>
                <a href="../logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
            </div>
        </header>

        <main class="konten">

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo e($flash['tipe']); ?> alert-dismissible fade show" role="alert">
                    <?php echo e($flash['pesan']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <!-- ===== TUGAS ===== -->
            <section id="seksi-tugas" class="seksi">

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-angka" id="cBelum">0</div>
                            <div class="mono mt-2">Belum Dikumpul</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-angka" id="cDikumpul">0</div>
                            <div class="mono mt-2">Sudah Dikumpul</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-angka" id="cDinilai">0</div>
                            <div class="mono mt-2">Sudah Dinilai</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div class="filter-wrap" id="filterTugas">
                        <button type="button" class="filter-btn active" data-filter="semua">Semua</button>
                        <button type="button" class="filter-btn" data-filter="belum">Belum</button>
                        <button type="button" class="filter-btn" data-filter="dikumpul">Dikumpul</button>
                        <button type="button" class="filter-btn" data-filter="dinilai">Dinilai</button>
                    </div>
                    <span class="mono small text-secondary" id="jumlahTampil"></span>
                </div>

                <div class="row g-3" id="daftarTugas"></div>
                <p id="kosong" class="text-center text-secondary mono py-5 d-none">Tidak ada tugas pada kategori ini.</p>
            </section>

            <!-- ===== NILAI ===== -->
            <section id="seksi-nilai" class="seksi d-none">

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-angka" id="nRata">-</div>
                            <div class="mono mt-2">Rata-rata Nilai</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-angka" id="nTinggi">-</div>
                            <div class="mono mt-2 text-truncate" id="nTinggiKet">Nilai Tertinggi</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-angka" id="nJumlah">0</div>
                            <div class="mono mt-2" id="nJumlahKet">Tugas Dinilai</div>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <!-- Rata-rata per mata pelajaran -->
                    <div class="col-lg-4">
                        <div class="kartu-nilai p-4 h-100">
                            <h6 class="fw-bold mb-3">Rata-rata per Mata Pelajaran</h6>
                            <div id="perMapel"></div>
                            <p class="mono small text-secondary mb-0 mt-3" id="ketKkm"></p>
                        </div>
                    </div>

                    <!-- Tabel nilai -->
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <h6 class="fw-bold mb-0">Riwayat Nilai</h6>
                            <select id="filterMapel" class="form-select form-select-sm mono" style="max-width: 240px;"></select>
                        </div>
                        <div class="tabel-nilai">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Tugas</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Dinilai</th>
                                            <th class="text-end">Nilai</th>
                                            <th class="text-end">Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabelNilai"></tbody>
                                </table>
                            </div>
                            <p id="nilaiKosong" class="text-center text-secondary mono py-4 mb-0 d-none">Belum ada tugas yang dinilai.</p>
                        </div>
                        <p class="mono small text-secondary mt-2 mb-0" id="ketMenunggu"></p>
                    </div>
                </div>
            </section>

            <!-- ===== DETAIL TUGAS & PENGUMPULAN ===== -->
            <section id="seksi-detail" class="seksi d-none">
                <div class="row g-3">
                    <div class="col-lg-7">
                        <div class="kartu-nilai p-4 mb-3">
                            <span class="badge-status mono" id="dtBadge"></span>
                            <h4 class="fw-bold mt-2 mb-1" id="dtJudul"></h4>
                            <div class="mono small text-secondary" id="dtMeta"></div>
                            <div class="mono small mt-3 pt-3 border-top" id="dtTenggat"></div>
                        </div>

                        <div class="kartu-nilai p-4 mb-3">
                            <h6 class="fw-bold mb-2">Deskripsi &amp; Instruksi</h6>
                            <div id="dtDeskripsi" style="white-space: pre-line;"></div>
                        </div>

                        <div class="kartu-nilai p-4">
                            <h6 class="fw-bold mb-2">Lampiran Materi</h6>
                            <div class="lampiran-box" id="dtLampiran"></div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="kartu-nilai p-4" id="dtKumpul"></div>
                    </div>
                </div>
            </section>

            <!-- ===== AKUN ===== -->
            <section id="seksi-akun" class="seksi d-none">
                <div class="row g-3">

                    <div class="col-lg-5">
                        <div class="kartu-akun tebal text-center p-4 mb-3">
                            <div class="avatar d-flex align-items-center justify-content-center mx-auto mb-3">
                                <?php echo e($inisial); ?>
                            </div>
                            <h4 class="fw-bold mb-1"><?php echo e($user['nama']); ?></h4>
                            <div class="mono small mb-3"><?php echo e($user['email']); ?></div>
                            <span class="pill-peran mono small"><?php echo e($keterangan); ?></span>
                        </div>

                        <div class="kartu-akun p-4 text-center">
                            <a href="../logout.php" class="btn-keluar">⎋ Keluar (Logout)</a>
                            <div class="mono small text-secondary mt-3">Sesi akan diarahkan kembali ke halaman Login</div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="kartu-akun mb-4">
                            <div class="baris-info">
                                <span class="mono">NISN / ID Pengguna</span>
                                <span class="mono"><?php echo e($id_pengguna); ?></span>
                            </div>
                            <div class="baris-info">
                                <span class="mono">Tahun Ajaran</span>
                                <span class="mono"><?php echo e($tahun_ajaran); ?></span>
                            </div>
                        </div>

                        <div class="fw-semibold mb-2">Pengaturan Akun</div>
                        <div class="kartu-akun">
                            <button type="button" class="baris-set" data-bs-toggle="modal" data-bs-target="#modalSandi">
                                <span class="mono">🔐 Ubah Kata Sandi</span><span>›</span>
                            </button>
                            <button type="button" class="baris-set" id="btnNotif">
                                <span class="mono">🔔 Notifikasi Tenggat Tugas</span>
                                <span class="mono text-secondary" id="statusNotif">Aktif</span>
                            </button>
                            <button type="button" class="baris-set" data-bs-toggle="modal" data-bs-target="#modalBantuan">
                                <span class="mono">❓ Pusat Bantuan</span><span>›</span>
                            </button>
                        </div>
                    </div>

                </div>
            </section>

        </main>
    </div>
</div>

<!-- Modal ubah kata sandi -->
<div class="modal fade" id="modalSandi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="../ubah_sandi.php" id="formSandi">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Kata Sandi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kata Sandi Lama</label>
                    <input type="password" name="lama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kata Sandi Baru</label>
                    <input type="password" name="baru" id="sandiBaru" class="form-control" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="konfirmasi" id="sandiKonf" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal pusat bantuan -->
<div class="modal fade" id="modalBantuan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pusat Bantuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Butuh bantuan menggunakan sistem?</p>
                <ul class="mb-0">
                    <li>Lupa kata sandi: hubungi admin sekolah.</li>
                    <li>Salah data akun: hubungi admin untuk memperbaikinya.</li>
                    <li>Pertanyaan soal tugas atau nilai: hubungi guru pengampu.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var tugas = <?php echo json_encode($tugas, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    var KKM = <?php echo (int)$kkm; ?>;
    var CSRF = <?php echo json_encode($csrf); ?>;
    var MAKS_MB = <?php echo (int)$maks_mb; ?>;
    var bukaAwal = <?php echo json_encode($buka_kode); ?>;

    var filterTugas = 'semua';
    var filterMapel = 'semua';
    var judulSeksi = { tugas: 'Daftar Tugas', nilai: 'Nilai Saya', detail: 'Detail Tugas', akun: 'Akun Saya' };
    var seksiAktif = 'tugas';
    var asalSeksi = 'tugas';

    /* ---------- Fungsi bantu ---------- */
    function el(tag, kelas, teks) {
        var x = document.createElement(tag);
        if (kelas) x.className = kelas;
        if (teks !== undefined) x.textContent = teks;
        return x;
    }
    function dinilaiSaja() {
        return tugas.filter(function (t) { return t.status === 'dinilai'; });
    }
    function labelStatus(t) {
        if (t.status === 'belum')    return { teks: 'Belum Dikumpul', kelas: 'badge-kuning' };
        if (t.status === 'dikumpul') return { teks: 'Sudah Dikumpul', kelas: 'badge-kuning' };
        return { teks: 'Dinilai: ' + t.nilai + '/100', kelas: 'badge-biru' };
    }
    function rata(arr) {
        if (arr.length === 0) return null;
        var j = 0;
        arr.forEach(function (t) { j += t.nilai; });
        return j / arr.length;
    }

    /* ---------- Detail tugas & pengumpulan ---------- */
    function formatUkuran(b) {
        if (b >= 1048576) return (b / 1048576).toFixed(1) + ' MB';
        return Math.max(1, Math.round(b / 1024)) + ' KB';
    }
    function hid(nama, nilai) {
        var i = document.createElement('input');
        i.type = 'hidden';
        i.name = nama;
        i.value = nilai;
        return i;
    }

    // Kotak info berkas yang sudah dikumpulkan
    function kotakBerkas(t) {
        var box = el('div', 'lampiran-box mb-3');
        box.appendChild(el('span', 'ikon', '📄'));
        var tx = el('div', 'flex-grow-1 overflow-hidden');
        tx.appendChild(el('div', 'fw-semibold small text-truncate', t.berkas ? t.berkas.nama : '-'));
        tx.appendChild(el('div', 'mono small text-secondary',
            (t.berkas ? t.berkas.ukuran + ' • ' : '') + 'Dikirim ' + t.dikirim));
        box.appendChild(tx);
        if (t.berkas && t.berkas.ada) {
            var a = el('a', 'btn btn-garis btn-sm', '⬇ Unduh');
            a.href = 'index.php?unduh=' + encodeURIComponent(t.kode);
            box.appendChild(a);
        }
        return box;
    }

    // Formulir unggah berkas
    function formKumpul(t, ganti) {
        var f = document.createElement('form');
        f.method = 'POST';
        f.action = 'index.php';
        f.enctype = 'multipart/form-data';
        f.autocomplete = 'off';
        f.appendChild(hid('csrf', CSRF));
        f.appendChild(hid('aksi', 'kumpul'));
        f.appendChild(hid('kode_tugas', t.kode));

        f.appendChild(el('label', 'form-label fw-semibold small', ganti ? 'Ganti Berkas' : 'Berkas Tugas *'));

        var input = document.createElement('input');
        input.type = 'file';
        input.name = 'berkas';
        input.className = 'd-none';
        input.accept = '.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg,.zip';
        f.appendChild(input);

        var kotak = el('div', 'lampiran mb-3');
        kotak.setAttribute('role', 'button');
        kotak.tabIndex = 0;
        function isiKotak(file) {
            kotak.innerHTML = '';
            kotak.appendChild(el('span', 'ikon', '📎'));
            var tx = el('div', 'overflow-hidden');
            if (file) {
                tx.appendChild(el('div', 'fw-semibold small text-truncate', file.name));
                tx.appendChild(el('div', 'mono small text-secondary', formatUkuran(file.size) + ' • Klik untuk ganti'));
            } else {
                tx.appendChild(el('div', 'fw-semibold small', 'Klik untuk memilih berkas'));
                tx.appendChild(el('div', 'mono small text-secondary',
                    'PDF, DOC, PPT, XLS, PNG, JPG, ZIP • maks ' + MAKS_MB + ' MB'));
            }
            kotak.appendChild(tx);
        }
        isiKotak(null);
        kotak.addEventListener('click', function () { input.click(); });
        kotak.addEventListener('keydown', function (ev) {
            if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); input.click(); }
        });
        input.addEventListener('change', function () {
            var file = input.files[0];
            if (!file) { isiKotak(null); return; }
            if (!/\.(pdf|docx?|pptx?|xlsx?|png|jpe?g|zip)$/i.test(file.name)) {
                alert('Format berkas tidak didukung.');
                input.value = '';
                isiKotak(null);
                return;
            }
            if (file.size > MAKS_MB * 1024 * 1024) {
                alert('Ukuran berkas maksimal ' + MAKS_MB + ' MB.');
                input.value = '';
                isiKotak(null);
                return;
            }
            isiKotak(file);
        });
        f.appendChild(kotak);

        f.appendChild(el('label', 'form-label fw-semibold small', 'Catatan untuk guru (opsional)'));
        var cat = document.createElement('textarea');
        cat.name = 'catatan';
        cat.rows = 3;
        cat.maxLength = 500;
        cat.className = 'form-control mb-3';
        cat.value = ganti ? (t.catatan_siswa || '') : '';
        f.appendChild(cat);

        var btn = el('button', 'btn btn-biru w-100', ganti ? 'Simpan Berkas Baru' : 'Kumpulkan Tugas');
        btn.type = 'submit';
        f.appendChild(btn);

        f.addEventListener('submit', function (ev) {
            if (!input.files[0]) {
                ev.preventDefault();
                alert('Pilih berkas terlebih dahulu!');
            }
        });
        return f;
    }

    function renderDetail(t) {
        var ls = labelStatus(t);
        var badge = document.getElementById('dtBadge');
        badge.textContent = ls.teks;
        badge.className = 'badge-status mono ' + ls.kelas;
        document.getElementById('dtJudul').textContent = t.judul;
        document.getElementById('dtMeta').textContent = t.matkul + ' • ' + t.guru;
        document.getElementById('dtTenggat').textContent = 'Tenggat: ' + t.tenggat;
        document.getElementById('dtDeskripsi').textContent = t.deskripsi || 'Tidak ada instruksi tambahan.';

        var lam = document.getElementById('dtLampiran');
        lam.innerHTML = '';
        if (t.lampiran) {
            lam.appendChild(el('span', 'ikon', '📎'));
            var tx = el('div');
            tx.appendChild(el('div', 'fw-semibold small', t.lampiran.nama));
            tx.appendChild(el('div', 'mono small text-secondary', t.lampiran.ukuran));
            lam.appendChild(tx);
        } else {
            lam.appendChild(el('span', 'text-secondary small', 'Tidak ada lampiran materi.'));
        }

        var p = document.getElementById('dtKumpul');
        p.innerHTML = '';

        if (t.status === 'dinilai') {
            p.appendChild(el('h6', 'fw-bold mb-3', 'Hasil Penilaian'));
            var baris = el('div', 'd-flex align-items-center gap-3 mb-3');
            baris.appendChild(el('span', 'chip-nilai mono fs-5 ' + (t.nilai >= KKM ? 'chip-lulus' : 'chip-remed'), t.nilai + '/100'));
            baris.appendChild(el('span', 'mono small text-secondary', 'Dinilai: ' + t.tgl_nilai));
            p.appendChild(baris);
            if (t.catatan) {
                var cb = el('div', 'alert alert-light border mb-3');
                cb.appendChild(el('div', 'fw-semibold mb-1', 'Catatan guru'));
                cb.appendChild(el('div', '', t.catatan));
                p.appendChild(cb);
            }
            if (t.berkas) {
                p.appendChild(kotakBerkas(t));
            } else if (t.dikirim) {
                p.appendChild(el('div', 'mono small text-secondary', 'Dikirim: ' + t.dikirim));
            }
            p.appendChild(el('div', 'mono small text-secondary mt-3', 'Tugas sudah dinilai, berkas tidak bisa diganti.'));
            return;
        }

        if (t.status === 'dikumpul') {
            p.appendChild(el('h6', 'fw-bold mb-3', 'Pengumpulan Anda'));
            p.appendChild(kotakBerkas(t));
            if (t.catatan_siswa) {
                var cs = el('div', 'alert alert-light border small mb-3');
                cs.appendChild(el('div', 'fw-semibold mb-1', 'Catatan Anda'));
                cs.appendChild(el('div', '', t.catatan_siswa));
                p.appendChild(cs);
            }
            p.appendChild(el('div', 'mono small text-secondary mb-3',
                'Menunggu penilaian guru. Anda masih bisa mengganti berkas sebelum dinilai.'));
            p.appendChild(formKumpul(t, true));
            return;
        }

        p.appendChild(el('h6', 'fw-bold mb-3', 'Kumpulkan Tugas'));
        p.appendChild(formKumpul(t, false));
    }

    function bukaDetail(t) {
        if (seksiAktif !== 'detail') asalSeksi = seksiAktif;
        renderDetail(t);
        tampilSeksi('detail', asalSeksi);
    }

    /* ---------- Halaman Tugas ---------- */
    function renderTugas() {
        var belum = 0, dikumpul = 0, dinilai = 0;
        tugas.forEach(function (t) {
            if (t.status === 'belum') belum++;
            else if (t.status === 'dikumpul') dikumpul++;
            else dinilai++;
        });
        document.getElementById('cBelum').textContent = belum;
        document.getElementById('cDikumpul').textContent = dikumpul;
        document.getElementById('cDinilai').textContent = dinilai;
        document.getElementById('angkaLonceng').textContent = belum;

        var wadah = document.getElementById('daftarTugas');
        wadah.innerHTML = '';
        var n = 0;
        tugas.forEach(function (t) {
            if (filterTugas !== 'semua' && t.status !== filterTugas) return;
            n++;
            var ls = labelStatus(t);
            var kol = el('div', 'col-md-6');
            var k = el('button', 'kartu' + (t.status === 'belum' ? ' tebal' : ''));
            k.type = 'button';
            k.addEventListener('click', function () { bukaDetail(t); });

            k.appendChild(el('span', 'panah', '›'));
            k.appendChild(el('span', 'badge-status mono ' + ls.kelas, ls.teks));
            k.appendChild(el('div', 'judul', t.judul));
            k.appendChild(el('div', 'mono small', t.matkul + ' • ' + t.guru));

            var foot = t.status === 'belum' ? 'Tenggat: ' + t.tenggat
                     : t.status === 'dikumpul' ? 'Dikirim: ' + t.dikirim
                     : 'Lihat catatan guru →';
            k.appendChild(el('div', 'footer-kartu mono', foot));

            kol.appendChild(k);
            wadah.appendChild(kol);
        });
        document.getElementById('jumlahTampil').textContent = 'Menampilkan ' + n + ' tugas';
        document.getElementById('kosong').classList.toggle('d-none', n !== 0);
    }

    /* ---------- Halaman Nilai ---------- */
    function renderNilai() {
        var dinilai = dinilaiSaja();
        var r = rata(dinilai);

        document.getElementById('nRata').textContent = r === null ? '-' : r.toFixed(1);

        var tertinggi = null;
        dinilai.forEach(function (t) { if (tertinggi === null || t.nilai > tertinggi.nilai) tertinggi = t; });
        document.getElementById('nTinggi').textContent = tertinggi ? tertinggi.nilai : '-';
        document.getElementById('nTinggiKet').textContent = tertinggi ? 'Tertinggi: ' + tertinggi.judul : 'Nilai Tertinggi';

        document.getElementById('nJumlah').textContent = dinilai.length + '/' + tugas.length;
        document.getElementById('nJumlahKet').textContent = 'Tugas Dinilai';

        // Rata-rata per mata pelajaran
        var kelompok = {}, urut = [];
        dinilai.forEach(function (t) {
            if (!kelompok[t.matkul]) { kelompok[t.matkul] = []; urut.push(t.matkul); }
            kelompok[t.matkul].push(t);
        });
        var wm = document.getElementById('perMapel');
        wm.innerHTML = '';
        if (urut.length === 0) {
            wm.appendChild(el('div', 'text-secondary small', 'Belum ada nilai.'));
        }
        urut.forEach(function (m) {
            var nilaiM = rata(kelompok[m]);
            var atas = el('div', 'd-flex justify-content-between mono small mb-1');
            atas.appendChild(el('span', 'text-truncate me-2', m));
            atas.appendChild(el('span', 'fw-bold', nilaiM.toFixed(1)));
            wm.appendChild(atas);
            var pb = el('div', 'progress mb-3');
            var bar = el('div', 'progress-bar');
            bar.style.width = Math.min(100, Math.round(nilaiM)) + '%';
            pb.appendChild(bar);
            wm.appendChild(pb);
        });
        document.getElementById('ketKkm').textContent = 'KKM ' + KKM + '. Nilai di bawah KKM ditandai kuning.';

        // Pilihan mata pelajaran
        var sel = document.getElementById('filterMapel');
        sel.innerHTML = '';
        var semua = document.createElement('option');
        semua.value = 'semua';
        semua.textContent = 'Semua Mata Pelajaran';
        sel.appendChild(semua);
        urut.forEach(function (m) {
            var o = document.createElement('option');
            o.value = m;
            o.textContent = m;
            sel.appendChild(o);
        });
        sel.value = (filterMapel === 'semua' || urut.indexOf(filterMapel) !== -1) ? filterMapel : 'semua';
        filterMapel = sel.value;

        // Tabel
        var tb = document.getElementById('tabelNilai');
        tb.innerHTML = '';
        var n = 0;
        dinilai.forEach(function (t) {
            if (filterMapel !== 'semua' && t.matkul !== filterMapel) return;
            n++;
            var tr = document.createElement('tr');

            var td1 = el('td');
            td1.appendChild(el('div', 'fw-semibold', t.judul));
            td1.appendChild(el('div', 'mono small text-secondary', t.guru));
            tr.appendChild(td1);

            tr.appendChild(el('td', 'small', t.matkul));
            tr.appendChild(el('td', 'mono small', t.tgl_nilai));

            var td4 = el('td', 'text-end');
            td4.appendChild(el('span', 'chip-nilai mono ' + (t.nilai >= KKM ? 'chip-lulus' : 'chip-remed'), t.nilai + '/100'));
            tr.appendChild(td4);

            var td5 = el('td', 'text-end');
            var b = el('button', 'btn btn-garis btn-sm px-3', 'Lihat');
            b.type = 'button';
            b.addEventListener('click', function () { bukaDetail(t); });
            td5.appendChild(b);
            tr.appendChild(td5);

            tb.appendChild(tr);
        });
        document.getElementById('nilaiKosong').classList.toggle('d-none', n !== 0);

        var menunggu = tugas.filter(function (t) { return t.status === 'dikumpul'; }).length;
        document.getElementById('ketMenunggu').textContent = menunggu > 0
            ? menunggu + ' tugas sudah dikumpul dan menunggu penilaian guru.'
            : '';
    }

    document.getElementById('filterMapel').addEventListener('change', function () {
        filterMapel = this.value;
        renderNilai();
    });

    /* ---------- Navigasi ---------- */
    function tampilSeksi(seksi, menu) {
        seksiAktif = seksi;
        document.querySelectorAll('.side-link').forEach(function (x) {
            x.classList.toggle('active', x.dataset.seksi === menu);
        });
        document.querySelectorAll('.seksi').forEach(function (s) {
            s.classList.toggle('d-none', s.id !== 'seksi-' + seksi);
        });
        document.getElementById('judulHalaman').textContent = judulSeksi[seksi];
        document.getElementById('btnKembali').classList.toggle('d-none', seksi !== 'detail');
    }
    function bukaSeksi(nama) {
        tampilSeksi(nama, nama);
        if (nama === 'nilai') renderNilai();
    }
    document.querySelectorAll('.side-link').forEach(function (b) {
        b.addEventListener('click', function () { bukaSeksi(b.dataset.seksi); });
    });
    document.getElementById('btnKembali').addEventListener('click', function () {
        bukaSeksi(asalSeksi);
    });

    document.querySelectorAll('#filterTugas .filter-btn').forEach(function (b) {
        b.addEventListener('click', function () {
            filterTugas = b.dataset.filter;
            document.querySelectorAll('#filterTugas .filter-btn').forEach(function (x) {
                x.classList.toggle('active', x === b);
            });
            renderTugas();
        });
    });

    /* ---------- Akun ---------- */
    document.getElementById('btnNotif').addEventListener('click', function () {
        var s = document.getElementById('statusNotif');
        s.textContent = (s.textContent === 'Aktif') ? 'Nonaktif' : 'Aktif';
    });
    document.getElementById('formSandi').addEventListener('submit', function (ev) {
        if (document.getElementById('sandiBaru').value !== document.getElementById('sandiKonf').value) {
            ev.preventDefault();
            alert('Konfirmasi kata sandi tidak sama!');
        }
    });

    /* ---------- Mulai ---------- */
    renderTugas();
    var tugasAwal = null;
    if (bukaAwal) {
        tugasAwal = tugas.filter(function (x) { return x.kode === bukaAwal; })[0] || null;
    }
    if (tugasAwal) {
        bukaDetail(tugasAwal);
    } else {
        var tujuan = location.hash.replace('#', '');
        if (tujuan && judulSeksi[tujuan] && tujuan !== 'detail') {
            bukaSeksi(tujuan);
        }
    }
</script>
</body>
</html>