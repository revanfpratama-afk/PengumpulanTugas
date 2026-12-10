<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
mysqli_report(MYSQLI_REPORT_OFF);
require_once __DIR__ . '/../koneksi.php';
$role_halaman = 'admin';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role_halaman) {
    header("Location: ../login.php");
    exit;
}
$user = $_SESSION['user'];

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// "10m lalu", "1j lalu", dst.
function waktu_lalu($waktu) {
    $selisih = max(0, time() - strtotime($waktu));
    if ($selisih < 60)     return 'baru saja';
    if ($selisih < 3600)   return floor($selisih / 60) . 'm lalu';
    if ($selisih < 86400)  return floor($selisih / 3600) . 'j lalu';
    return floor($selisih / 86400) . 'h lalu';
}

// "Budi Santoso" -> "BS"
function inisial($nama) {
    $kata = preg_split('/\s+/', trim($nama));
    $hasil = '';
    foreach (array_slice($kata, 0, 2) as $k) {
        $hasil .= mb_strtoupper(mb_substr($k, 0, 1));
    }
    return $hasil;
}

// Tambahkan kolom kelas, nip, dan status ke tabel users kalau belum ada
function pastikan_kolom($koneksi) {
    $kolom = [
        'kelas'  => "ALTER TABLE users ADD COLUMN kelas VARCHAR(30) NULL AFTER nisn",
        'nip'    => "ALTER TABLE users ADD COLUMN nip VARCHAR(30) NULL AFTER kelas",
        'status' => "ALTER TABLE users ADD COLUMN status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif' AFTER role",
    ];
    foreach ($kolom as $nama => $sql) {
        $r = mysqli_query($koneksi, "SHOW COLUMNS FROM users LIKE '$nama'");
        if ($r && mysqli_num_rows($r) === 0) {
            mysqli_query($koneksi, $sql);
        }
    }
}
pastikan_kolom($koneksi);

// Token CSRF untuk semua formulir
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['csrf'];

// Pesan sekali tampil, lalu kembali ke tab Pengguna
function flash($tipe, $pesan) {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
    header("Location: index.php#pengguna");
    exit;
}

$daftar_kelas = ['XI RPL 1', 'XI RPL 2', 'XI TKJ 1', 'XI TKJ 2'];

/* ---------- Proses formulir: tambah, edit, ubah status ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], (string)$_POST['csrf'])) {
        flash('danger', 'Sesi formulir tidak valid, muat ulang halaman lalu coba lagi.');
    }
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int)($_POST['id_user'] ?? 0);

    if ($aksi === 'status') {
        $baru = (($_POST['status'] ?? '') === 'nonaktif') ? 'nonaktif' : 'aktif';
        $stmt = mysqli_prepare($koneksi, "UPDATE users SET status = ? WHERE id_user = ? AND role IN ('siswa','guru')");
        mysqli_stmt_bind_param($stmt, "si", $baru, $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            flash('success', $baru === 'aktif' ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.');
        }
        flash('warning', 'Status akun tidak berubah.');
    }

    if ($aksi === 'tambah' || $aksi === 'edit') {
        $role  = $_POST['role'] ?? '';
        $nama  = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $nisn  = trim($_POST['nisn'] ?? '');
        $kelas = trim($_POST['kelas'] ?? '');
        $nip   = trim($_POST['nip'] ?? '');

        if (!in_array($role, ['siswa', 'guru'])) {
            flash('danger', 'Peran tidak valid!');
        }
        if ($nama === '') {
            flash('danger', 'Nama wajib diisi!');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('danger', 'Format email tidak valid!');
        }
        if ($role === 'siswa') {
            if (!preg_match('/^[0-9]{5,20}$/', $nisn)) {
                flash('danger', 'NISN harus berupa angka (5-20 digit)!');
            }
            if (!in_array($kelas, $daftar_kelas)) {
                flash('danger', 'Pilih kelas siswa!');
            }
            $nip = null;
        } else {
            if (!preg_match('/^[0-9]{8,25}$/', $nip)) {
                flash('danger', 'NIP harus berupa angka (8-25 digit)!');
            }
            $nisn  = null;
            $kelas = null;
        }
        if ($aksi === 'tambah' && $pass === '') {
            flash('danger', 'Kata sandi wajib diisi!');
        }

        // Email, NISN, dan NIP tidak boleh dipakai akun lain
        $idCek = ($aksi === 'edit') ? $id : 0;
        $cek = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE (email = ? OR nisn = ? OR nip = ?) AND id_user <> ?");
        mysqli_stmt_bind_param($cek, "sssi", $email, $nisn, $nip, $idCek);
        mysqli_stmt_execute($cek);
        if (mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0) {
            flash('danger', 'Email, NISN, atau NIP sudah dipakai akun lain!');
        }

        if ($aksi === 'tambah') {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO users (nama, nisn, kelas, nip, email, password, role, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'aktif')");
            mysqli_stmt_bind_param($stmt, "sssssss", $nama, $nisn, $kelas, $nip, $email, $hash, $role);
            if (mysqli_stmt_execute($stmt)) {
                flash('success', 'Pengguna "' . $nama . '" berhasil ditambahkan.');
            }
            flash('danger', 'Gagal menambahkan pengguna: ' . mysqli_stmt_error($stmt));
        }

        // edit
        if ($pass !== '') {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($koneksi,
                "UPDATE users SET nama = ?, nisn = ?, kelas = ?, nip = ?, email = ?, role = ?, password = ?
                 WHERE id_user = ? AND role IN ('siswa','guru')");
            mysqli_stmt_bind_param($stmt, "sssssssi", $nama, $nisn, $kelas, $nip, $email, $role, $hash, $id);
        } else {
            $stmt = mysqli_prepare($koneksi,
                "UPDATE users SET nama = ?, nisn = ?, kelas = ?, nip = ?, email = ?, role = ?
                 WHERE id_user = ? AND role IN ('siswa','guru')");
            mysqli_stmt_bind_param($stmt, "ssssssi", $nama, $nisn, $kelas, $nip, $email, $role, $id);
        }
        if (mysqli_stmt_execute($stmt)) {
            flash('success', 'Data pengguna "' . $nama . '" berhasil disimpan.');
        }
        flash('danger', 'Gagal menyimpan perubahan: ' . mysqli_stmt_error($stmt));
    }

    flash('danger', 'Aksi tidak dikenal.');
}

/* ---------- Ambil data ---------- */
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$res = mysqli_query($koneksi,
    "SELECT id_user, nama, nisn, kelas, nip, email, role, status, created_at FROM users ORDER BY id_user ASC");
if (!$res) {
    die('Gagal membaca tabel users: ' . e(mysqli_error($koneksi)) . '. Pastikan kolom kelas, nip, dan status sudah ada.');
}

$semua       = [];   // seluruh akun
$pengguna    = [];   // siswa dan guru saja (untuk Manajemen Pengguna)
$per_role    = ['siswa' => 0, 'guru' => 0, 'admin' => 0];
$aktif_role  = ['siswa' => 0, 'guru' => 0, 'admin' => 0];
$kelas_dipakai = [];
while ($r = mysqli_fetch_assoc($res)) {
    $semua[] = $r;
    if (isset($per_role[$r['role']])) {
        $per_role[$r['role']]++;
        if ($r['status'] === 'aktif') {
            $aktif_role[$r['role']]++;
        }
    }
    if ($r['role'] !== 'admin') {
        $pengguna[] = $r;
    }
    if ($r['role'] === 'siswa' && !empty($r['kelas'])) {
        $kelas_dipakai[$r['kelas']] = true;
    }
}
$total_akun      = array_sum($per_role);
$n_siswa         = count(array_filter($pengguna, function ($p) { return $p['role'] === 'siswa'; }));
$n_guru          = count(array_filter($pengguna, function ($p) { return $p['role'] === 'guru'; }));
$kelas_terdaftar = count($kelas_dipakai);

// Aktivitas terbaru = 3 akun yang terakhir dibuat
$urut = $semua;
usort($urut, function ($a, $b) {
    $c = strcmp($b['created_at'], $a['created_at']);
    return $c !== 0 ? $c : ((int)$b['id_user'] - (int)$a['id_user']);
});
$aktivitas = array_slice($urut, 0, 3);

// Data contoh (belum ada tabel tugas)
$tugas_berjalan = 28;
$kelas_contoh = [
    ['kelas' => 'XI RPL 1', 'siswa' => 32, 'tugas' => 6, 'persen' => 88],
    ['kelas' => 'XI RPL 2', 'siswa' => 30, 'tugas' => 5, 'persen' => 100],
    ['kelas' => 'XI TKJ 1', 'siswa' => 34, 'tugas' => 4, 'persen' => 61],
    ['kelas' => 'XI TKJ 2', 'siswa' => 33, 'tugas' => 7, 'persen' => 47],
];

$pengguna_js = [];
foreach ($pengguna as $p) {
    $pengguna_js[] = [
        'id_user' => (int)$p['id_user'], 'nama' => $p['nama'], 'nisn' => $p['nisn'],
        'kelas' => $p['kelas'], 'nip' => $p['nip'], 'email' => $p['email'],
        'role' => $p['role'], 'status' => $p['status'],
    ];
}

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
    <title>Dashboard Admin - SIPETUG</title>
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
        .avatar-kecil { width: 40px; height: 40px; border-radius: .5rem; background: #eef0fb; border: 1px solid #b8860b;
                        font-size: 1.1rem; flex-shrink: 0; }

        .utama   { flex: 1; min-width: 0; }
        .header-utama { display: flex; justify-content: space-between; align-items: center; gap: 1rem;
                        padding: 1.1rem 2rem; background: #fff; border-bottom: 1px solid #dee2e6; }
        .konten  { padding: 2rem; }

        .lonceng { border: 1px solid #ced4da; border-radius: .5rem; padding: .5rem .85rem; background: #fff; }
        .lonceng .angka { background: var(--kuning); color: #3d2f00; border-radius: .3rem; padding: 0 .45rem; margin-left: .4rem; font-weight: 600; }

        .btn-biru  { background: var(--biru); border-color: var(--biru); color: #fff; font-weight: 600; }
        .btn-biru:hover { background: #002d8f; color: #fff; }
        .btn-garis { background: #fff; border: 1px solid #adb5bd; color: #212529; font-weight: 600; }
        .btn-garis:hover { background: #f1f3f9; }
        .btn-lav   { background: #eef0fb; border: 1px solid #adb5bd; color: #212529; font-weight: 600; }
        .btn-lav:hover { background: #e2e6f7; }

        /* Overview */
        .stat-card  { background: #fff; border: 1px solid #ced4da; border-radius: .5rem; padding: 1.25rem 1.5rem; height: 100%; }
        .stat-card.tebal { border-color: #212529; }
        .stat-angka { font-size: 2rem; font-weight: 700; line-height: 1.1; }
        .judul-biru { display: inline-block; background: var(--biru); color: #fff; font-weight: 700;
                      font-size: 1.3rem; padding: .85rem 1.6rem; border-radius: .5rem; }
        .daftar-aktivitas { background: #fff; border: 1px solid #ced4da; border-radius: .5rem; }
        .item-aktivitas { display: flex; justify-content: space-between; align-items: center; gap: 1rem;
                          padding: 1.1rem 1.5rem; border-bottom: 1px solid #ced4da; }
        .item-aktivitas:last-child { border-bottom: 0; }
        .progress { height: 8px; border: 1px solid #adb5bd; background: #fff; }
        .progress-bar { background: var(--biru); }

        /* Manajemen Pengguna */
        .filter-wrap { display: inline-flex; flex-wrap: wrap; background: #eef0f8; border: 1px solid #ced4e6;
                       border-radius: .5rem; padding: .35rem; }
        .filter-btn  { border: 0; background: none; padding: .45rem 1.3rem; border-radius: .4rem; font-weight: 600; font-size: .85rem; }
        .filter-btn.active { background: var(--biru); color: #fff; }
        .tabel-pengguna { background: #fff; border: 1px solid #212529; border-radius: .5rem; overflow: hidden; }
        .tabel-pengguna thead { --bs-table-bg: #eef0fb; }
        .tabel-pengguna thead th { font-size: .8rem; font-weight: 600; border-bottom: 1px solid #ced4da; padding: .75rem 1.1rem; }
        .tabel-pengguna tbody td { padding: .8rem 1.1rem; border-color: #ced4da; }
        .tabel-pengguna tr.baris-nonaktif { --bs-table-bg: #eef0fb; color: #6c757d; }
        .ava { width: 34px; height: 34px; border: 1px solid #b8860b; border-radius: .4rem; background: #f6f1e3;
               font-size: .7rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
               font-family: ui-monospace, SFMono-Regular, Consolas, "Courier New", monospace; }
        .ava.pudar { border-color: #adb5bd; background: #f1f3f9; color: #6c757d; }
        .chip { display: inline-block; border-radius: .25rem; padding: .1rem .6rem; font-size: .78rem; white-space: nowrap; }
        .chip-aktif    { background: var(--biru); color: #fff; border: 1px solid var(--biru); }
        .chip-nonaktif { background: #fff; color: #6c757d; border: 1px solid #adb5bd; }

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
            .item-aktivitas { flex-direction: column; align-items: flex-start; gap: .25rem; }
        }
    </style>
</head>
<body>
<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <div class="logo-kecil d-flex align-items-center justify-content-center">🛡️</div>
            <div>
                <div class="fw-bold fs-5 lh-1">SIPETUG</div>
                <div class="small text-secondary mono">Portal Admin</div>
            </div>
        </div>
        <nav class="menu">
            <button type="button" class="side-link active" data-seksi="overview">📊 Overview</button>
            <button type="button" class="side-link" data-seksi="pengguna">👥 Pengguna</button>
            <button type="button" class="side-link" data-seksi="monitoring">📈 Monitoring</button>
            <button type="button" class="side-link" data-seksi="akun">👤 Akun</button>
        </nav>
        <div class="profil-side">
            <div class="avatar-kecil d-flex align-items-center justify-content-center">🛡️</div>
            <div class="overflow-hidden">
                <div class="fw-semibold text-truncate"><?php echo e($user['nama']); ?></div>
                <div class="small text-secondary mono text-truncate">Role: Administrator</div>
            </div>
        </div>
    </aside>

    <div class="utama">
        <header class="header-utama">
            <h4 class="fw-bold mb-0" id="judulHalaman">Overview Dashboard</h4>
            <div class="d-flex align-items-center gap-3">
                <span class="small d-none d-sm-inline"><?php echo e($user['nama']); ?></span>
                <span class="lonceng" title="Aktivitas terbaru">🔔<span class="angka"><?php echo count($aktivitas); ?></span></span>
                <a href="../logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
            </div>
        </header>

        <main class="konten">

            <!-- ===== OVERVIEW ===== -->
            <section id="seksi-overview" class="seksi">
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-angka"><?php echo $aktif_role['siswa']; ?></div>
                            <div class="mono mt-2">Total Siswa Aktif</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-angka"><?php echo $aktif_role['guru']; ?></div>
                            <div class="mono mt-2">Total Guru</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <div class="stat-angka"><?php echo $kelas_terdaftar; ?></div>
                            <div class="mono mt-2">Kelas Terdaftar</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="stat-card tebal">
                            <div class="stat-angka"><?php echo $tugas_berjalan; ?></div>
                            <div class="mono mt-2">Tugas Berjalan</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4"><span class="judul-biru">Aktivitas Sistem Terbaru</span></div>

                <div class="daftar-aktivitas">
                    <?php foreach ($aktivitas as $a): ?>
                        <div class="item-aktivitas">
                            <div>
                                <div class="fw-semibold">Akun <?php echo e($a['role']); ?> baru ditambahkan</div>
                                <div class="mono small"><?php echo e($a['nama']); ?> ▪ <?php echo e($a['email']); ?></div>
                            </div>
                            <div class="mono small text-nowrap"><?php echo e(waktu_lalu($a['created_at'])); ?></div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (count($aktivitas) === 0): ?>
                        <div class="item-aktivitas text-secondary">Belum ada aktivitas.</div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- ===== MANAJEMEN PENGGUNA ===== -->
            <section id="seksi-pengguna" class="seksi d-none">

                <?php if ($flash): ?>
                    <div class="alert alert-<?php echo e($flash['tipe']); ?> alert-dismissible fade show" role="alert">
                        <?php echo e($flash['pesan']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div class="input-group" style="max-width: 300px;">
                            <span class="input-group-text bg-white">🔍</span>
                            <input type="search" id="cariPengguna" class="form-control" placeholder="Cari nama, NISN, atau NIP...">
                        </div>
                        <div class="filter-wrap" id="tabPengguna">
                            <button type="button" class="filter-btn active" data-tab="semua">Semua (<?php echo count($pengguna); ?>)</button>
                            <button type="button" class="filter-btn" data-tab="siswa">Siswa (<?php echo $n_siswa; ?>)</button>
                            <button type="button" class="filter-btn" data-tab="guru">Guru (<?php echo $n_guru; ?>)</button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-biru" id="btnTambah">👤＋ Tambah Pengguna</button>
                </div>

                <div class="tabel-pengguna">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Pengguna</th>
                                    <th>Peran &amp; Kelas / NIP</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pengguna as $p):
                                    $nonaktif = ($p['status'] === 'nonaktif');
                                    $keterangan = ($p['role'] === 'siswa')
                                        ? 'Siswa • ' . (!empty($p['kelas']) ? $p['kelas'] : '-')
                                        : 'Guru • NIP ' . (!empty($p['nip']) ? $p['nip'] : '-');
                                ?>
                                    <tr class="baris-pengguna<?php echo $nonaktif ? ' baris-nonaktif' : ''; ?>"
                                        data-role="<?php echo e($p['role']); ?>"
                                        data-teks="<?php echo e(strtolower($p['nama'] . ' ' . $p['email'] . ' ' . $p['nisn'] . ' ' . $p['nip'])); ?>">
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="ava<?php echo $nonaktif ? ' pudar' : ''; ?>"><?php echo e(inisial($p['nama'])); ?></div>
                                                <span class="<?php echo $nonaktif ? '' : 'fw-semibold'; ?>"><?php echo e($p['nama']); ?></span>
                                            </div>
                                        </td>
                                        <td class="mono small"><?php echo e($keterangan); ?></td>
                                        <td>
                                            <span class="chip mono <?php echo $nonaktif ? 'chip-nonaktif' : 'chip-aktif'; ?>">
                                                <?php echo $nonaktif ? 'Nonaktif' : 'Aktif'; ?>
                                            </span>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <button type="button" class="btn btn-garis btn-sm px-3 btn-edit"
                                                    data-id="<?php echo (int)$p['id_user']; ?>">Edit</button>
                                            <?php if ($nonaktif): ?>
                                                <button type="button" class="btn btn-biru btn-sm px-3 btn-status"
                                                        data-id="<?php echo (int)$p['id_user']; ?>">Aktifkan</button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-lav btn-sm px-3 btn-status"
                                                        data-id="<?php echo (int)$p['id_user']; ?>">Nonaktifkan</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p id="penggunaKosong" class="text-center text-secondary mono py-4 mb-0 d-none">Tidak ada pengguna yang cocok.</p>
                </div>

                <div class="mono small text-secondary mt-2" id="jumlahPengguna"></div>
            </section>

            <!-- ===== MONITORING ===== -->
            <section id="seksi-monitoring" class="seksi d-none">
                <div class="row g-3">
                    <div class="col-lg-5">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body">
                                <h5 class="fw-bold mb-3">Distribusi Pengguna</h5>
                                <?php foreach (['siswa' => 'Siswa', 'guru' => 'Guru', 'admin' => 'Admin'] as $k => $nama): ?>
                                    <?php $persen = $total_akun > 0 ? round($per_role[$k] / $total_akun * 100) : 0; ?>
                                    <div class="d-flex justify-content-between mono small mb-1">
                                        <span><?php echo $nama; ?></span>
                                        <span><?php echo $per_role[$k]; ?> (<?php echo $persen; ?>%)</span>
                                    </div>
                                    <div class="progress mb-3"><div class="progress-bar" style="width: <?php echo $persen; ?>%"></div></div>
                                <?php endforeach; ?>
                                <div class="mono small text-secondary">Total: <?php echo $total_akun; ?> akun</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body">
                                <h5 class="fw-bold mb-1">Pengumpulan Tugas per Kelas</h5>
                                <p class="small text-secondary mb-3">Data contoh, belum terhubung ke database.</p>
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead class="table-light">
                                            <tr><th>Kelas</th><th>Siswa</th><th>Tugas</th><th style="min-width:140px;">Terkumpul</th></tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($kelas_contoh as $k): ?>
                                                <tr>
                                                    <td><?php echo e($k['kelas']); ?></td>
                                                    <td><?php echo (int)$k['siswa']; ?></td>
                                                    <td><?php echo (int)$k['tugas']; ?></td>
                                                    <td>
                                                        <div class="mono small"><?php echo (int)$k['persen']; ?>%</div>
                                                        <div class="progress"><div class="progress-bar" style="width: <?php echo (int)$k['persen']; ?>%"></div></div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ===== AKUN ===== -->
            <section id="seksi-akun" class="seksi d-none">
                <div class="row g-3">

                    <div class="col-lg-5">
                        <div class="kartu-akun tebal text-center p-4 mb-3">
                            <div class="avatar d-flex align-items-center justify-content-center mx-auto mb-3">
                                <?php echo e(inisial($user['nama'])); ?>
                            </div>
                            <h4 class="fw-bold mb-1"><?php echo e($user['nama']); ?></h4>
                            <div class="mono small mb-3"><?php echo e($user['email']); ?></div>
                            <span class="pill-peran mono small"><?php echo e(ucfirst($user['role'])); ?></span>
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
                                <span class="mono">🔔 Notifikasi Sistem</span>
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

<!-- Formulir tersembunyi untuk ubah status -->
<form method="POST" action="index.php" id="formStatus" class="d-none">
    <input type="hidden" name="csrf" value="<?php echo e($csrf); ?>">
    <input type="hidden" name="aksi" value="status">
    <input type="hidden" name="id_user" id="sId" value="">
    <input type="hidden" name="status" id="sStatus" value="">
</form>

<!-- Modal tambah / edit pengguna -->
<div class="modal fade" id="modalPengguna" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="index.php" autocomplete="off">
            <input type="hidden" name="csrf" value="<?php echo e($csrf); ?>">
            <input type="hidden" name="aksi" id="fAksi" value="tambah">
            <input type="hidden" name="id_user" id="fId" value="0">

            <div class="modal-header">
                <h5 class="modal-title" id="mpTitle">Tambah Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="fRole">Peran</label>
                    <select name="role" id="fRole" class="form-select">
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="fNama">Nama Lengkap</label>
                    <input type="text" name="nama" id="fNama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="fEmail">Email</label>
                    <input type="email" name="email" id="fEmail" class="form-control" required>
                </div>

                <div class="row" id="barisSiswa">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-semibold" for="fNisn">NISN</label>
                        <input type="text" name="nisn" id="fNisn" class="form-control" inputmode="numeric">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label fw-semibold" for="fKelas">Kelas</label>
                        <select name="kelas" id="fKelas" class="form-select">
                            <option value="">Pilih kelas</option>
                            <?php foreach ($daftar_kelas as $k): ?>
                                <option value="<?php echo e($k); ?>"><?php echo e($k); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3 d-none" id="barisGuru">
                    <label class="form-label fw-semibold" for="fNip">NIP</label>
                    <input type="text" name="nip" id="fNip" class="form-control" inputmode="numeric">
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold" for="fPassword">Kata Sandi</label>
                    <input type="password" name="password" id="fPassword" class="form-control">
                    <div class="form-text" id="hintSandi"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-biru btn-sm px-3">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal ubah kata sandi (akun admin sendiri) -->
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
                <p class="mb-2">Butuh bantuan mengelola sistem?</p>
                <ul class="mb-0">
                    <li>Tambah, ubah, atau nonaktifkan akun lewat menu Pengguna.</li>
                    <li>Akun yang dinonaktifkan tidak bisa login sampai diaktifkan kembali.</li>
                    <li>Lupa kata sandi pengguna: buka Edit, lalu isi kata sandi baru.</li>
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
    var pengguna = <?php echo json_encode($pengguna_js, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

    var judulSeksi = {
        overview: 'Overview Dashboard', pengguna: 'Manajemen Pengguna',
        monitoring: 'Monitoring', akun: 'Akun'
    };
    var tabAktif = 'semua';
    var modalPengguna = new bootstrap.Modal(document.getElementById('modalPengguna'));

    /* ---------- Navigasi ---------- */
    function bukaSeksi(nama) {
        document.querySelectorAll('.side-link').forEach(function (x) {
            x.classList.toggle('active', x.dataset.seksi === nama);
        });
        document.querySelectorAll('.seksi').forEach(function (s) {
            s.classList.toggle('d-none', s.id !== 'seksi-' + nama);
        });
        document.getElementById('judulHalaman').textContent = judulSeksi[nama];
    }
    document.querySelectorAll('.side-link').forEach(function (btn) {
        btn.addEventListener('click', function () { bukaSeksi(btn.dataset.seksi); });
    });

    /* ---------- Cari & filter pengguna ---------- */
    var baris = document.querySelectorAll('.baris-pengguna');
    function saring() {
        var kata = document.getElementById('cariPengguna').value.trim().toLowerCase();
        var n = 0;
        baris.forEach(function (tr) {
            var cocok = (tabAktif === 'semua' || tr.dataset.role === tabAktif) &&
                        (kata === '' || tr.dataset.teks.indexOf(kata) !== -1);
            tr.classList.toggle('d-none', !cocok);
            if (cocok) n++;
        });
        document.getElementById('jumlahPengguna').textContent = 'Menampilkan ' + n + ' dari ' + baris.length + ' pengguna';
        document.getElementById('penggunaKosong').classList.toggle('d-none', n !== 0);
    }
    document.getElementById('cariPengguna').addEventListener('input', saring);
    document.querySelectorAll('#tabPengguna .filter-btn').forEach(function (b) {
        b.addEventListener('click', function () {
            tabAktif = b.dataset.tab;
            document.querySelectorAll('#tabPengguna .filter-btn').forEach(function (x) {
                x.classList.toggle('active', x === b);
            });
            saring();
        });
    });

    /* ---------- Tambah / edit pengguna ---------- */
    function cariPengguna(id) {
        for (var i = 0; i < pengguna.length; i++) {
            if (pengguna[i].id_user === id) return pengguna[i];
        }
        return null;
    }
    function aturPeran() {
        var siswa = document.getElementById('fRole').value === 'siswa';
        document.getElementById('barisSiswa').classList.toggle('d-none', !siswa);
        document.getElementById('barisGuru').classList.toggle('d-none', siswa);
        ['fNisn', 'fKelas'].forEach(function (id) {
            var x = document.getElementById(id);
            x.disabled = !siswa;
            x.required = siswa;
        });
        var nip = document.getElementById('fNip');
        nip.disabled = siswa;
        nip.required = !siswa;
    }
    function bukaForm(p) {
        var tambah = !p;
        document.getElementById('mpTitle').textContent = tambah ? 'Tambah Pengguna' : 'Edit Pengguna';
        document.getElementById('fAksi').value = tambah ? 'tambah' : 'edit';
        document.getElementById('fId').value = tambah ? 0 : p.id_user;
        document.getElementById('fRole').value = tambah ? 'siswa' : p.role;
        document.getElementById('fNama').value = tambah ? '' : p.nama;
        document.getElementById('fEmail').value = tambah ? '' : p.email;
        document.getElementById('fNisn').value = (tambah || !p.nisn) ? '' : p.nisn;
        document.getElementById('fKelas').value = (tambah || !p.kelas) ? '' : p.kelas;
        document.getElementById('fNip').value = (tambah || !p.nip) ? '' : p.nip;
        document.getElementById('fPassword').value = '';
        document.getElementById('fPassword').required = tambah;
        document.getElementById('hintSandi').textContent = tambah ? '' : 'Kosongkan jika tidak ingin mengubah kata sandi.';
        aturPeran();
        modalPengguna.show();
    }
    document.getElementById('fRole').addEventListener('change', aturPeran);
    document.getElementById('btnTambah').addEventListener('click', function () { bukaForm(null); });
    document.querySelectorAll('.btn-edit').forEach(function (b) {
        b.addEventListener('click', function () {
            var p = cariPengguna(parseInt(b.dataset.id, 10));
            if (p) bukaForm(p);
        });
    });

    /* ---------- Aktifkan / nonaktifkan ---------- */
    document.querySelectorAll('.btn-status').forEach(function (b) {
        b.addEventListener('click', function () {
            var p = cariPengguna(parseInt(b.dataset.id, 10));
            if (!p) return;
            var ke = (p.status === 'aktif') ? 'nonaktif' : 'aktif';
            var teks = (ke === 'nonaktif')
                ? 'Nonaktifkan akun ' + p.nama + '? Pengguna tidak akan bisa login.'
                : 'Aktifkan kembali akun ' + p.nama + '?';
            if (!confirm(teks)) return;
            document.getElementById('sId').value = p.id_user;
            document.getElementById('sStatus').value = ke;
            document.getElementById('formStatus').submit();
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
    aturPeran();
    saring();
    var tujuan = location.hash.replace('#', '');
    if (tujuan && judulSeksi[tujuan]) {
        bukaSeksi(tujuan);
    }
</script>
</body>
</html>