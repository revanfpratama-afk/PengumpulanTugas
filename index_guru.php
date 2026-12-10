<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
$role_halaman = 'guru';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role_halaman) {
    header("Location: ../login.php");
    exit;
}
$user = $_SESSION['user'];

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// Pilihan "Kelas & Mata Pelajaran" (data contoh)
$kelas_mapel = [
    ['kelas' => 'XI RPL 1', 'mapel' => 'RPL',   'label' => 'XI RPL 1 — Rekayasa Perangkat Lunak', 'siswa' => 32],
    ['kelas' => 'XI RPL 2', 'mapel' => 'UI/UX', 'label' => 'XI RPL 2 — UI/UX',                    'siswa' => 30],
];

// Daftar nama siswa contoh (32 siswa)
$pool = [
    'Budi Santoso', 'Siti Nurhaliza', 'Ahmad Rifai', 'Dewi Puspita',
    'Rizky Ramadhan', 'Putri Amelia', 'Fajar Nugroho', 'Indah Permata',
    'Dimas Prasetyo', 'Nadia Safitri', 'Eko Wahyudi', 'Rina Marlina',
    'Yoga Pratama', 'Salsabila Putri', 'Andi Setiawan', 'Mega Lestari',
    'Hendra Gunawan', 'Lestari Ayu', 'Bagas Saputra', 'Citra Kirana',
    'Taufik Hidayat', 'Anisa Rahma', 'Reza Maulana', 'Fitri Handayani',
    'Galih Permadi', 'Wulan Sari', 'Arif Budiman', 'Melati Anggraini',
    'Rangga Firmansyah', 'Tiara Andini', 'Okta Maulana', 'Zahra Aulia',
];

// Waktu kirim contoh: [tanggal-jam, jenis file]
function waktu_kirim($i, $dasar) {
    $hari = $dasar + ($i % 4);
    $jam  = 8 + (($i * 7) % 14);
    $mnt  = ($i * 13) % 60;
    $tipe = ($i % 3 === 0) ? 'PNG' : 'PDF';
    return [sprintf('%d Nov, %02d:%02d', $hari, $jam, $mnt), $tipe];
}

// Batas ketuntasan (KKM)
$kkm = 75;

// Siswa contoh yang semuanya sudah dinilai
function siswa_dinilai($pool, $n, $prefix, $seed, $dasar) {
    $arr = [];
    for ($i = 0; $i < $n; $i++) {
        $w = waktu_kirim($i, $dasar);
        $arr[] = [
            'nama' => $pool[$i], 'nisn' => sprintf('%s%03d', $prefix, 500 + $i),
            'status' => 'dinilai', 'waktu' => $w[0], 'file' => $w[1],
            'nilai' => 70 + (($i * $seed + $seed * 3) % 29), 'catatan' => '',
        ];
    }
    return $arr;
}

// Tugas 1: 32 siswa -> 28 mengumpulkan (18 perlu dinilai, 10 dinilai), 4 belum
$belum_idx   = [7, 15, 23];
$dinilai_idx = [1, 4, 6, 9, 11, 14, 17, 20, 25];
$siswa1 = [];
foreach ($pool as $i => $nama) {
    $s = [
        'nama' => $nama, 'nisn' => sprintf('00812%03d', 500 + $i),
        'status' => 'perlu', 'waktu' => '', 'file' => '', 'nilai' => null, 'catatan' => '',
    ];
    if ($i === 0) {
        $s['waktu'] = '24 Nov, 14:20'; $s['file'] = 'PDF';
    } elseif ($i === 1) {
        $s['waktu'] = '24 Nov, 11:05'; $s['file'] = 'PDF';
    } elseif ($i === 2) {
        $s['status'] = 'dinilai'; $s['nilai'] = 90; $s['waktu'] = '23 Nov, 16:40'; $s['file'] = 'PDF';
    } elseif ($i === 3) {
        $s['status'] = 'belum';
    } else {
        $j = $i - 4;
        if (in_array($j, $belum_idx)) {
            $s['status'] = 'belum';
        } else {
            if (in_array($j, $dinilai_idx)) {
                $s['status'] = 'dinilai';
                $s['nilai']  = 70 + (($j * 7) % 30);
            }
            $w = waktu_kirim($i, 22);
            $s['waktu'] = $w[0];
            $s['file']  = $w[1];
        }
    }
    $siswa1[] = $s;
}

// Tugas 2: 30 siswa, semuanya sudah dinilai
$siswa2 = [];
for ($i = 0; $i < 30; $i++) {
    $w = waktu_kirim($i, 17);
    $siswa2[] = [
        'nama' => $pool[$i], 'nisn' => sprintf('00813%03d', 500 + $i),
        'status' => 'dinilai', 'waktu' => $w[0], 'file' => $w[1],
        'nilai' => 75 + (($i * 5) % 25), 'catatan' => '',
    ];
}

// Data tugas contoh (nanti bisa diganti dengan data dari database)
$tugas = [
    [
        'judul'     => 'Tugas 1: Diagram Use Case UML',
        'kelas'     => 'XI RPL 1',
        'mapel'     => 'RPL',
        'deskripsi' => "1. Identifikasi minimal 3 aktor utama (Siswa, Guru, Admin).\n2. Gambarkan relasi <<include>> dan <<extend>>.\n3. Ekspor dalam format PDF atau PNG.",
        'tanggal'   => '2026-11-25',
        'jam'       => '23:59',
        'lampiran'  => ['nama' => 'Panduan_Diagram_UML.pdf', 'ukuran' => '1.2 MB'],
        'siswa'     => $siswa1,
    ],
    [
        'judul'     => 'Laporan Wireframe Mobile',
        'kelas'     => 'XI RPL 2',
        'mapel'     => 'UI/UX',
        'deskripsi' => "Buat wireframe aplikasi mobile minimal 5 layar, lalu kumpulkan dalam satu file PDF.",
        'tanggal'   => '2026-11-20',
        'jam'       => '23:59',
        'lampiran'  => null,
        'siswa'     => $siswa2,
    ],
    [
        'judul'     => 'Tugas 2: Class Diagram',
        'kelas'     => 'XI RPL 1',
        'mapel'     => 'RPL',
        'deskripsi' => "Buat class diagram untuk sistem perpustakaan sekolah.",
        'tanggal'   => '2026-11-04',
        'jam'       => '23:59',
        'lampiran'  => null,
        'siswa'     => siswa_dinilai($pool, 32, '00812', 7, 2),
    ],
    [
        'judul'     => 'Tugas 3: Activity Diagram',
        'kelas'     => 'XI RPL 1',
        'mapel'     => 'RPL',
        'deskripsi' => "Gambarkan alur proses peminjaman buku dengan activity diagram.",
        'tanggal'   => '2026-11-11',
        'jam'       => '23:59',
        'lampiran'  => null,
        'siswa'     => siswa_dinilai($pool, 32, '00812', 11, 9),
    ],
    [
        'judul'     => 'Tugas 4: Sequence Diagram',
        'kelas'     => 'XI RPL 1',
        'mapel'     => 'RPL',
        'deskripsi' => "Buat sequence diagram untuk proses login pengguna.",
        'tanggal'   => '2026-11-18',
        'jam'       => '23:59',
        'lampiran'  => null,
        'siswa'     => siswa_dinilai($pool, 32, '00812', 13, 15),
    ],
];

// Inisial untuk avatar (R. Pratama, S.Kom -> RP)
$kata = preg_split('/\s+/', trim($user['nama']));
$inisial = '';
foreach (array_slice($kata, 0, 3) as $kt) {
    $inisial .= mb_strtoupper(mb_substr($kt, 0, 1));
}
$daftar_mapel = implode(' & ', array_unique(array_column($kelas_mapel, 'mapel')));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Guru - SIPETUG</title>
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
                        border: 2px solid #b8860b; font-size: .8rem; font-weight: 700; flex-shrink: 0; }

        .utama   { flex: 1; min-width: 0; }
        .header-utama { display: flex; justify-content: space-between; align-items: center; gap: 1rem;
                        padding: 1.1rem 2rem; background: #fff; border-bottom: 1px solid #dee2e6; }
        .konten  { padding: 2rem; }

        .btn-kembali { width: 40px; height: 40px; border: 1px solid #212529; border-radius: .4rem; background: #fff;
                       font-size: 1.1rem; line-height: 1; }
        .btn-kembali:hover { background: #f1f3f9; }

        .lonceng { border: 1px solid #ced4da; border-radius: .5rem; padding: .5rem .85rem; background: #fff; }
        .lonceng .angka { background: var(--kuning); color: #3d2f00; border-radius: .3rem; padding: 0 .45rem; margin-left: .4rem; font-weight: 600; }

        /* Dashboard */
        .stat-card  { background: #fff; border: 1px solid #212529; border-radius: .5rem; padding: 1.25rem 1.5rem; height: 100%; }
        .stat-angka { font-size: 2rem; font-weight: 700; line-height: 1.1; }

        .btn-biru  { background: var(--biru); border-color: var(--biru); color: #fff; font-weight: 600; }
        .btn-biru:hover { background: #002d8f; color: #fff; }
        .btn-garis { background: #fff; border: 1px solid #212529; color: #212529; font-weight: 600; }
        .btn-garis:hover { background: #f1f3f9; }

        .filter-wrap { display: inline-flex; flex-wrap: wrap; background: #eef0f8; border: 1px solid #ced4e6;
                       border-radius: .5rem; padding: .35rem; }
        .filter-btn  { border: 0; background: none; padding: .55rem 1.4rem; border-radius: .4rem; font-weight: 600; }
        .filter-btn.active { background: var(--biru); color: #fff; }

        .kartu { border: 1px solid #212529; border-radius: .5rem; padding: 1.25rem; height: 100%; background: #fff; }
        .kartu .judul { font-size: 1.2rem; font-weight: 600; margin: .35rem 0 1rem; }
        .badge-status { display: inline-block; padding: .2rem .6rem; border-radius: .3rem; font-size: .85rem; }
        .badge-aktif   { background: var(--biru);   color: #fff; }
        .badge-selesai { background: var(--kuning); color: #3d2f00; }
        .progress { height: 8px; border: 1px solid #adb5bd; background: #fff; }
        .progress-bar { background: var(--biru); }
        .kartu .aksi { border-top: 1px solid #ced4da; margin-top: 1rem; padding-top: 1rem; }

        /* Form Buat / Edit Tugas */
        .kartu-form { background: #fff; border: 1px solid #212529; border-radius: .5rem; max-width: 780px; }
        .kartu-form .form-label { font-size: .8rem; font-weight: 600; margin-bottom: .3rem; }
        .kartu-form .form-control, .kartu-form .form-select { border-color: #adb5bd; font-size: .9rem; }
        .lampiran { display: flex; align-items: center; gap: .85rem; padding: .85rem 1rem; cursor: pointer;
                    background: #eef0fb; border: 1px solid #d5d9ee; border-radius: .4rem; }
        .lampiran:hover { background: #e4e8f8; }
        .lampiran .ikon { color: var(--biru); font-size: 1.2rem; }
        .lampiran .btn-hapus { margin-left: auto; border: 0; background: none; font-size: 1.1rem; padding: .25rem .5rem; }
        .garis-aksi { border-top: 1px solid #ced4da; margin-top: 1.25rem; padding-top: 1.25rem; }

        /* Daftar Pengumpulan Siswa (Penilaian) */
        .kartu-info { background: #fff; border: 1px solid #ced4da; border-radius: .5rem; padding: 1rem 1.25rem; }
        .pill-hitung { border: 1px solid #212529; border-radius: .3rem; padding: .2rem .7rem; background: #eef0fb; white-space: nowrap; }
        .tabel-siswa { background: #fff; border: 1px solid #212529; border-radius: .5rem; overflow: hidden; }
        .tabel-siswa thead { --bs-table-bg: #eef0fb; }
        .tabel-siswa thead th { font-size: .8rem; font-weight: 600; border-bottom: 1px solid #ced4da; padding: .75rem 1.1rem; }
        .tabel-siswa tbody td { padding: .8rem 1.1rem; border-color: #ced4da; }
        .tabel-siswa tr.baris-belum { --bs-table-bg: #eef0fb; color: #6c757d; }
        .ava { width: 34px; height: 34px; border: 1px solid #b8860b; border-radius: .4rem; background: #f6f1e3;
               font-size: .7rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
               font-family: ui-monospace, SFMono-Regular, Consolas, "Courier New", monospace; }
        .ava.pudar { border-color: #adb5bd; background: #f1f3f9; color: #6c757d; }
        .chip { display: inline-block; border: 1px solid #212529; border-radius: .25rem; padding: .1rem .55rem;
                font-size: .78rem; background: #fff; white-space: nowrap; }
        .chip-nilai  { background: var(--kuning); border-color: var(--kuning); color: #3d2f00; }
        .chip-kosong { border-color: #adb5bd; color: #6c757d; background: #f1f3f9; }

        /* Rekap Nilai */
        .stat-ringan { border-color: #ced4da; }
        .stat-angka.kecil { font-size: 1.6rem; }
        .tabel-rekap th, .tabel-rekap td { white-space: nowrap; }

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
            <div class="logo-kecil d-flex align-items-center justify-content-center">🎓</div>
            <div>
                <div class="fw-bold fs-5 lh-1">SIPETUG</div>
                <div class="small text-secondary mono">Portal Guru</div>
            </div>
        </div>
        <nav class="menu">
            <button type="button" class="side-link active" data-seksi="dashboard">📊 Dashboard</button>
            <button type="button" class="side-link" data-seksi="buat">➕ Buat Tugas</button>
            <button type="button" class="side-link" data-seksi="penilaian">✅ Penilaian</button>
            <button type="button" class="side-link" data-seksi="rekap">📑 Rekap Excel</button>
            <button type="button" class="side-link" data-seksi="akun">👤 Akun</button>
        </nav>
        <div class="profil-side">
            <div class="avatar-kecil d-flex align-items-center justify-content-center"><?php echo e($inisial); ?></div>
            <div class="overflow-hidden">
                <div class="fw-semibold text-truncate"><?php echo e($user['nama']); ?></div>
                <div class="small text-secondary mono text-truncate">Guru • <?php echo e($daftar_mapel); ?></div>
            </div>
        </div>
    </aside>

    <div class="utama">
        <header class="header-utama">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn-kembali d-none" id="btnKembali" title="Kembali ke dashboard">←</button>
                <h4 class="fw-bold mb-0" id="judulHalaman">Dashboard Tugas</h4>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="small d-none d-sm-inline"><?php echo e($user['nama']); ?></span>
                <span class="lonceng" title="Tugas yang perlu diperiksa">🔔<span class="angka" id="angkaLonceng">0</span></span>
                <a href="../logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
            </div>
        </header>

        <main class="konten">

            <div class="alert alert-success d-none" id="bannerSukses" role="alert"></div>

            <!-- ===== DASHBOARD ===== -->
            <section id="seksi-dashboard" class="seksi">
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-angka" id="statAktif">0</div>
                            <div class="mono mt-2">Tugas Aktif</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-angka" id="statPerlu">0</div>
                            <div class="mono mt-2">Perlu Dinilai</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-biru btn-lg" data-ke="buat">＋ Buat Tugas</button>
                            <button type="button" class="btn btn-garis btn-lg" data-ke="rekap">📑 Rekap Excel</button>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h5 class="fw-bold mb-0">Daftar Tugas Dibuat</h5>
                    <div class="filter-wrap" id="filterKelas">
                        <button type="button" class="filter-btn active" data-filter="semua">Semua</button>
                        <button type="button" class="filter-btn" data-filter="XI RPL 1">XI RPL 1</button>
                        <button type="button" class="filter-btn" data-filter="XI RPL 2">XI RPL 2</button>
                    </div>
                </div>

                <div class="row g-3" id="daftarTugas"></div>
                <p id="kosong" class="text-center text-secondary mono py-5 d-none">Belum ada tugas untuk kelas ini.</p>
            </section>

            <!-- ===== BUAT / EDIT TUGAS ===== -->
            <section id="seksi-buat" class="seksi d-none">
                <form id="formTugas" class="kartu-form p-4" autocomplete="off">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="fJudul">Judul Tugas *</label>
                            <input type="text" id="fJudul" class="form-control mono" maxlength="150" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fKelasMapel">Kelas &amp; Mata Pelajaran *</label>
                            <select id="fKelasMapel" class="form-select mono" required></select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fTanggal">Tanggal Tenggat *</label>
                            <input type="date" id="fTanggal" class="form-control mono" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fJam">Jam Tenggat *</label>
                            <input type="time" id="fJam" class="form-control mono" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="fDeskripsi">Deskripsi &amp; Instruksi</label>
                            <textarea id="fDeskripsi" class="form-control mono" rows="5"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Lampiran Materi (Opsional)</label>
                            <div class="lampiran" id="kotakLampiran" role="button" tabindex="0"></div>
                            <input type="file" id="fFile" class="d-none"
                                   accept=".pdf,.doc,.docx,.ppt,.pptx,.png,.jpg,.jpeg">
                        </div>
                    </div>

                    <div class="garis-aksi d-flex justify-content-end">
                        <button type="submit" class="btn btn-biru px-4">Terbitkan Tugas</button>
                    </div>
                </form>
            </section>

            <!-- ===== PENILAIAN: DAFTAR PENGUMPULAN SISWA ===== -->
            <section id="seksi-penilaian" class="seksi d-none">
                <p id="penilaianKosong" class="d-none text-center text-secondary mono py-5">Belum ada tugas. Buat tugas terlebih dahulu.</p>

                <div id="penilaianIsi">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <label class="small fw-semibold mb-0" for="pilihTugas">Pilih tugas</label>
                        <select id="pilihTugas" class="form-select form-select-sm mono" style="max-width: 380px;"></select>
                    </div>

                    <div class="kartu-info d-flex justify-content-between align-items-center gap-3 mb-3">
                        <div>
                            <div class="mono small" id="phKelas"></div>
                            <div class="fs-5 fw-bold" id="phJudul"></div>
                        </div>
                        <span class="pill-hitung mono small" id="phHitung"></span>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="input-group" style="max-width: 340px;">
                            <span class="input-group-text bg-white">🔍</span>
                            <input type="search" id="cariSiswa" class="form-control" placeholder="Cari nama atau NISN siswa...">
                        </div>
                        <div class="filter-wrap" id="tabNilai">
                            <button type="button" class="filter-btn active" data-tab="perlu" id="tabPerlu">Perlu Nilai (0)</button>
                            <button type="button" class="filter-btn" data-tab="dinilai" id="tabDinilai">Dinilai (0)</button>
                            <button type="button" class="filter-btn" data-tab="belum" id="tabBelum">Belum (0)</button>
                        </div>
                    </div>

                    <div class="tabel-siswa">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Siswa</th>
                                        <th>Waktu Kirim</th>
                                        <th>Status / Nilai</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelSiswa"></tbody>
                            </table>
                        </div>
                        <p id="siswaKosong" class="text-center text-secondary mono py-4 mb-0 d-none">Tidak ada siswa pada kategori ini.</p>
                    </div>
                </div>
            </section>

            <!-- ===== REKAP NILAI & EKSPOR EXCEL ===== -->
            <section id="seksi-rekap" class="seksi d-none">

                <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-3">
                    <div class="d-flex flex-wrap gap-3">
                        <div>
                            <label class="form-label small mono mb-1" for="rKelas">Kelas</label>
                            <select id="rKelas" class="form-select form-select-sm mono" style="min-width: 160px;"></select>
                        </div>
                        <div>
                            <label class="form-label small mono mb-1" for="rMapel">Mata Pelajaran</label>
                            <select id="rMapel" class="form-select form-select-sm mono" style="min-width: 190px;"></select>
                        </div>
                    </div>
                    <button type="button" class="btn btn-biru" id="btnXlsx">📊 Unduh Rekap Excel (.xlsx)</button>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card stat-ringan">
                            <div class="stat-angka kecil" id="rRata">-</div>
                            <div class="mono mt-1 text-secondary">Rata-rata Kelas</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card stat-ringan">
                            <div class="stat-angka kecil" id="rTuntas">-</div>
                            <div class="mono mt-1 text-secondary">Siswa Tuntas</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card stat-ringan">
                            <div class="stat-angka kecil" id="rTotal">0</div>
                            <div class="mono mt-1 text-secondary">Total Tugas</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-end mb-2">
                    <h6 class="fw-bold mb-0">Pratinjau Tabel Nilai</h6>
                    <span class="mono small text-secondary">Format: .XLSX</span>
                </div>

                <div class="tabel-siswa">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 tabel-rekap">
                            <thead><tr id="rHead"></tr></thead>
                            <tbody id="rBody"></tbody>
                        </table>
                    </div>
                    <p id="rKosong" class="text-center text-secondary mono py-4 mb-0 d-none">Belum ada tugas untuk kelas ini.</p>
                </div>

                <p class="mono small text-secondary mt-2 mb-0" id="rKet"></p>
            </section>

            <!-- ===== AKUN ===== -->
            <section id="seksi-akun" class="seksi d-none">
                <?php
                $id_pengguna = !empty($user['nisn'])
                    ? $user['nisn']
                    : 'ID-' . str_pad($user['id_user'], 4, '0', STR_PAD_LEFT);
                $th = (int)date('Y');
                $tahun_ajaran = ((int)date('n') >= 7) ? $th . '/' . ($th + 1) : ($th - 1) . '/' . $th;
                ?>
                <div class="row g-3">

                    <div class="col-lg-5">
                        <div class="kartu-akun tebal text-center p-4 mb-3">
                            <div class="avatar d-flex align-items-center justify-content-center mx-auto mb-3">
                                <?php echo e($inisial); ?>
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

<!-- Modal beri / ubah nilai -->
<div class="modal fade" id="modalNilai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="formNilai" autocomplete="off">
            <div class="modal-header">
                <h5 class="modal-title" id="mnTitle">Beri Nilai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="fw-semibold" id="mnNama"></div>
                <div class="mono small text-secondary mb-3" id="mnBerkas"></div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="mnNilai">Nilai (0-100)</label>
                    <input type="number" id="mnNilai" class="form-control" min="0" max="100" step="1" required>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold" for="mnCatatan">Catatan untuk siswa (opsional)</label>
                    <textarea id="mnCatatan" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-biru btn-sm px-3">Simpan Nilai</button>
            </div>
        </form>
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
                    <li>Kendala teknis: laporkan ke admin atau pengelola sistem.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    var tugas = <?php echo json_encode($tugas, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    var KKM = <?php echo (int)$kkm; ?>;
    var kelasMapel = <?php echo json_encode($kelas_mapel, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    var pool = <?php echo json_encode($pool, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

    var filterAktif = 'semua';
    var editIndex = -1;        // -1 = tugas baru, selain itu = indeks tugas yang diedit
    var lampiran = null;       // {nama, ukuran} atau null
    var penilaianIdx = 0;      // tugas yang sedang dibuka di halaman Penilaian
    var tabNilai = 'perlu';    // perlu | dinilai | belum
    var cari = '';
    var siswaDinilai = null;   // siswa yang sedang diberi nilai

    var bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    var judulSeksi = {
        dashboard: 'Dashboard Tugas', buat: 'Buat / Edit Tugas', penilaian: 'Daftar Pengumpulan Siswa',
        rekap: 'Rekap Nilai & Ekspor Excel', akun: 'Akun Saya'
    };
    var modalNilai = new bootstrap.Modal(document.getElementById('modalNilai'));

    /* ---------- Fungsi bantu ---------- */
    function el(tag, kelas, teks) {
        var x = document.createElement(tag);
        if (kelas) x.className = kelas;
        if (teks !== undefined) x.textContent = teks;
        return x;
    }
    function pad3(n) {
        n = String(n);
        while (n.length < 3) n = '0' + n;
        return n;
    }
    function inisial(nama) {
        var p = nama.trim().split(/\s+/);
        var s = p[0].charAt(0);
        if (p.length > 1) s += p[1].charAt(0);
        return s.toUpperCase();
    }
    function formatTanggal(iso) {          // 2026-11-25 -> 25 Nov 2026
        var p = (iso || '').split('-');
        if (p.length !== 3) return '-';
        return parseInt(p[2], 10) + ' ' + bulan[parseInt(p[1], 10) - 1] + ' ' + p[0];
    }
    function formatUkuran(b) {
        if (b >= 1048576) return (b / 1048576).toFixed(1) + ' MB';
        return Math.max(1, Math.round(b / 1024)) + ' KB';
    }
    function tampilBanner(teks) {
        var b = document.getElementById('bannerSukses');
        b.textContent = teks;
        b.classList.remove('d-none');
        clearTimeout(tampilBanner.t);
        tampilBanner.t = setTimeout(function () { b.classList.add('d-none'); }, 3500);
    }

    // Hitung ringkasan tugas dari daftar siswanya
    function hitung(t) {
        var h = { total: t.siswa.length, dikumpul: 0, dinilai: 0, perlu: 0, belum: 0 };
        t.siswa.forEach(function (s) {
            if (s.status === 'belum') {
                h.belum++;
            } else {
                h.dikumpul++;
                if (s.status === 'dinilai') h.dinilai++; else h.perlu++;
            }
        });
        return h;
    }
    function statusTugas(t) {
        var h = hitung(t);
        return (h.total > 0 && h.dinilai === h.total) ? 'selesai' : 'aktif';
    }
    function tugasDefault() {
        for (var i = 0; i < tugas.length; i++) {
            if (hitung(tugas[i]).perlu > 0) return i;
        }
        return 0;
    }
    function buatRoster(kmIdx) {
        var km = kelasMapel[kmIdx];
        var arr = [];
        for (var i = 0; i < km.siswa && i < pool.length; i++) {
            arr.push({ nama: pool[i], nisn: '0081' + (2 + kmIdx) + pad3(500 + i),
                       status: 'belum', waktu: '', file: '', nilai: null, catatan: '' });
        }
        return arr;
    }

    /* ---------- Dashboard ---------- */
    function render() {
        var aktif = 0, perlu = 0, lonceng = 0;
        tugas.forEach(function (t) {
            var h = hitung(t);
            if (statusTugas(t) === 'aktif') aktif++;
            perlu += h.perlu;
            if (h.perlu > 0) lonceng++;
        });
        document.getElementById('statAktif').textContent = aktif;
        document.getElementById('statPerlu').textContent = perlu;
        document.getElementById('angkaLonceng').textContent = lonceng;

        var wadah = document.getElementById('daftarTugas');
        wadah.innerHTML = '';
        var tampil = [];
        tugas.forEach(function (t, i) {
            if (filterAktif === 'semua' || t.kelas === filterAktif) tampil.push({ t: t, i: i });
        });

        tampil.forEach(function (x) {
            var t = x.t, idx = x.i, h = hitung(t), st = statusTugas(t);
            var kol = el('div', 'col-md-6');
            var k = el('div', 'kartu');

            var atas = el('div', 'd-flex justify-content-between align-items-start');
            atas.appendChild(el('span', 'mono small', t.kelas + ' • ' + t.mapel));
            atas.appendChild(el('span', 'badge-status mono ' + (st === 'aktif' ? 'badge-aktif' : 'badge-selesai'),
                st === 'aktif' ? 'Aktif' : 'Selesai'));
            k.appendChild(atas);

            k.appendChild(el('div', 'judul', t.judul));

            var info1 = el('div', 'd-flex justify-content-between mono small mb-1');
            info1.appendChild(el('span', '', 'Dikumpul: ' + h.dikumpul + '/' + h.total));
            info1.appendChild(el('span', '', st === 'selesai'
                ? h.dinilai + '/' + h.dikumpul + ' dinilai'
                : h.perlu + ' perlu dinilai'));
            k.appendChild(info1);

            var pb = el('div', 'progress');
            var bar = el('div', 'progress-bar');
            bar.style.width = (h.total > 0 ? Math.round(h.dikumpul / h.total * 100) : 0) + '%';
            pb.appendChild(bar);
            k.appendChild(pb);

            var aksi = el('div', 'aksi d-flex justify-content-between');
            var bEdit = el('button', 'btn btn-garis btn-sm', 'Edit');
            bEdit.type = 'button';
            bEdit.addEventListener('click', function () {
                isiForm(idx);
                bukaSeksi('buat');
            });
            var bLain = el('button', 'btn btn-sm ' + (st === 'aktif' ? 'btn-biru' : 'btn-garis'),
                st === 'aktif' ? 'Periksa Pengumpulan →' : 'Lihat Nilai');
            bLain.type = 'button';
            bLain.addEventListener('click', function () { bukaPenilaian(idx); });
            aksi.appendChild(bEdit);
            aksi.appendChild(bLain);
            k.appendChild(aksi);

            kol.appendChild(k);
            wadah.appendChild(kol);
        });
        document.getElementById('kosong').classList.toggle('d-none', tampil.length !== 0);
    }

    /* ---------- Penilaian: Daftar Pengumpulan Siswa ---------- */
    function renderPenilaian() {
        var ada = tugas.length > 0;
        document.getElementById('penilaianIsi').classList.toggle('d-none', !ada);
        document.getElementById('penilaianKosong').classList.toggle('d-none', ada);
        if (!ada) return;

        if (penilaianIdx < 0 || penilaianIdx >= tugas.length) penilaianIdx = tugasDefault();
        var t = tugas[penilaianIdx];
        var h = hitung(t);

        var sel = document.getElementById('pilihTugas');
        sel.innerHTML = '';
        tugas.forEach(function (x, i) {
            var o = document.createElement('option');
            o.value = i;
            o.textContent = x.judul + ' (' + x.kelas + ')';
            sel.appendChild(o);
        });
        sel.value = penilaianIdx;

        document.getElementById('phKelas').textContent = t.kelas + ' • ' + t.mapel;
        document.getElementById('phJudul').textContent = t.judul;
        document.getElementById('phHitung').textContent = h.dikumpul + '/' + h.total + ' Dikumpul';

        document.getElementById('tabPerlu').textContent = 'Perlu Nilai (' + h.perlu + ')';
        document.getElementById('tabDinilai').textContent = 'Dinilai (' + h.dinilai + ')';
        document.getElementById('tabBelum').textContent = 'Belum (' + h.belum + ')';
        document.querySelectorAll('#tabNilai .filter-btn').forEach(function (b) {
            b.classList.toggle('active', b.dataset.tab === tabNilai);
        });

        var kata = cari.trim().toLowerCase();
        var tb = document.getElementById('tabelSiswa');
        tb.innerHTML = '';
        var n = 0;

        t.siswa.forEach(function (s) {
            if (s.status !== tabNilai) return;
            if (kata && s.nama.toLowerCase().indexOf(kata) === -1 && s.nisn.indexOf(kata) === -1) return;
            n++;

            var tr = el('tr', s.status === 'belum' ? 'baris-belum' : '');

            // Kolom Siswa
            var td1 = el('td');
            var wrap = el('div', 'd-flex align-items-center gap-2');
            wrap.appendChild(el('div', 'ava' + (s.status === 'belum' ? ' pudar' : ''), inisial(s.nama)));
            wrap.appendChild(el('span', s.status === 'belum' ? '' : 'fw-semibold', s.nama));
            td1.appendChild(wrap);
            tr.appendChild(td1);

            // Kolom Waktu Kirim
            tr.appendChild(el('td', 'mono small',
                s.status === 'belum' ? 'Belum mengumpulkan' : s.waktu + ' • ' + s.file));

            // Kolom Status / Nilai
            var td3 = el('td');
            if (s.status === 'perlu') {
                td3.appendChild(el('span', 'chip mono', 'Perlu Dinilai'));
            } else if (s.status === 'dinilai') {
                td3.appendChild(el('span', 'chip chip-nilai mono', 'Nilai: ' + s.nilai + '/100'));
            } else {
                td3.appendChild(el('span', 'chip chip-kosong mono', 'Kosong'));
            }
            tr.appendChild(td3);

            // Kolom Aksi
            var td4 = el('td', 'text-end');
            if (s.status === 'perlu') {
                var bN = el('button', 'btn btn-biru btn-sm px-3', 'Nilai');
                bN.type = 'button';
                bN.addEventListener('click', function () { bukaNilai(s); });
                td4.appendChild(bN);
            } else if (s.status === 'dinilai') {
                var bU = el('button', 'btn btn-garis btn-sm px-3', 'Ubah');
                bU.type = 'button';
                bU.addEventListener('click', function () { bukaNilai(s); });
                td4.appendChild(bU);
            } else {
                td4.appendChild(el('span', '', '–'));
            }
            tr.appendChild(td4);

            tb.appendChild(tr);
        });

        document.getElementById('siswaKosong').classList.toggle('d-none', n !== 0);
    }

    function bukaPenilaian(i) {
        if (tugas.length === 0) {
            renderPenilaian();
            bukaSeksi('penilaian');
            return;
        }
        penilaianIdx = i;
        var h = hitung(tugas[i]);
        tabNilai = h.perlu > 0 ? 'perlu' : (h.dinilai > 0 ? 'dinilai' : 'belum');
        cari = '';
        document.getElementById('cariSiswa').value = '';
        renderPenilaian();
        bukaSeksi('penilaian');
    }

    function bukaNilai(s) {
        siswaDinilai = s;
        document.getElementById('mnTitle').textContent = (s.status === 'dinilai') ? 'Ubah Nilai' : 'Beri Nilai';
        document.getElementById('mnNama').textContent = s.nama + ' (' + s.nisn + ')';
        document.getElementById('mnBerkas').textContent = 'Dikirim ' + s.waktu + ' • ' + s.file;
        document.getElementById('mnNilai').value = (s.nilai === null || s.nilai === undefined) ? '' : s.nilai;
        document.getElementById('mnCatatan').value = s.catatan || '';
        modalNilai.show();
    }

    document.getElementById('formNilai').addEventListener('submit', function (ev) {
        ev.preventDefault();
        var v = parseInt(document.getElementById('mnNilai').value, 10);
        if (isNaN(v) || v < 0 || v > 100) {
            alert('Nilai harus berupa angka 0-100!');
            return;
        }
        siswaDinilai.status = 'dinilai';
        siswaDinilai.nilai = v;
        siswaDinilai.catatan = document.getElementById('mnCatatan').value.trim();
        modalNilai.hide();
        tampilBanner('Nilai ' + siswaDinilai.nama + ' berhasil disimpan.');
        render();
        renderPenilaian();
    });

    document.getElementById('pilihTugas').addEventListener('change', function () {
        bukaPenilaian(parseInt(this.value, 10));
    });
    document.getElementById('cariSiswa').addEventListener('input', function () {
        cari = this.value;
        renderPenilaian();
    });
    document.querySelectorAll('#tabNilai .filter-btn').forEach(function (b) {
        b.addEventListener('click', function () {
            tabNilai = b.dataset.tab;
            renderPenilaian();
        });
    });

    /* ---------- Form Buat / Edit Tugas ---------- */
    var selKelas = document.getElementById('fKelasMapel');
    kelasMapel.forEach(function (km, i) {
        var o = document.createElement('option');
        o.value = i;
        o.textContent = km.label;
        selKelas.appendChild(o);
    });

    function tampilLampiran() {
        var kotak = document.getElementById('kotakLampiran');
        kotak.innerHTML = '';
        kotak.appendChild(el('span', 'ikon', '📎'));
        var teks = el('div');
        if (lampiran) {
            teks.appendChild(el('div', 'fw-semibold small', lampiran.nama));
            teks.appendChild(el('div', 'mono small text-secondary', lampiran.ukuran + ' • Klik untuk ganti'));
            kotak.appendChild(teks);
            var hapus = el('button', 'btn-hapus', '🗑');
            hapus.type = 'button';
            hapus.title = 'Hapus lampiran';
            hapus.addEventListener('click', function (ev) {
                ev.stopPropagation();
                lampiran = null;
                document.getElementById('fFile').value = '';
                tampilLampiran();
            });
            kotak.appendChild(hapus);
        } else {
            teks.appendChild(el('div', 'fw-semibold small', 'Klik untuk unggah lampiran'));
            teks.appendChild(el('div', 'mono small text-secondary', 'PDF, DOC, DOCX, PPT, PPTX, PNG, JPG • maks 5 MB'));
            kotak.appendChild(teks);
        }
    }

    document.getElementById('kotakLampiran').addEventListener('click', function () {
        document.getElementById('fFile').click();
    });
    document.getElementById('kotakLampiran').addEventListener('keydown', function (ev) {
        if (ev.key === 'Enter' || ev.key === ' ') {
            ev.preventDefault();
            document.getElementById('fFile').click();
        }
    });
    document.getElementById('fFile').addEventListener('change', function () {
        var f = this.files[0];
        if (!f) return;
        if (!/\.(pdf|docx?|pptx?|png|jpe?g)$/i.test(f.name)) {
            alert('Format file tidak didukung. Gunakan PDF, DOC, DOCX, PPT, PPTX, PNG, atau JPG.');
            this.value = '';
            return;
        }
        if (f.size > 5 * 1024 * 1024) {
            alert('Ukuran file maksimal 5 MB.');
            this.value = '';
            return;
        }
        lampiran = { nama: f.name, ukuran: formatUkuran(f.size) };
        tampilLampiran();
    });

    function resetForm() {
        editIndex = -1;
        document.getElementById('formTugas').reset();
        document.getElementById('fJam').value = '23:59';
        lampiran = null;
        document.getElementById('fFile').value = '';
        tampilLampiran();
    }

    function isiForm(i) {
        var t = tugas[i];
        editIndex = i;
        document.getElementById('fJudul').value = t.judul;
        var idx = 0;
        kelasMapel.forEach(function (km, n) {
            if (km.kelas === t.kelas && km.mapel === t.mapel) idx = n;
        });
        selKelas.value = idx;
        document.getElementById('fTanggal').value = t.tanggal || '';
        document.getElementById('fJam').value = t.jam || '23:59';
        document.getElementById('fDeskripsi').value = t.deskripsi || '';
        lampiran = t.lampiran ? { nama: t.lampiran.nama, ukuran: t.lampiran.ukuran } : null;
        document.getElementById('fFile').value = '';
        tampilLampiran();
    }

    // Tugas contoh: belum disimpan ke database
    document.getElementById('formTugas').addEventListener('submit', function (ev) {
        ev.preventDefault();
        var kmIdx = parseInt(selKelas.value, 10);
        var km = kelasMapel[kmIdx];
        var data = {
            judul: document.getElementById('fJudul').value.trim(),
            kelas: km.kelas,
            mapel: km.mapel,
            deskripsi: document.getElementById('fDeskripsi').value,
            tanggal: document.getElementById('fTanggal').value,
            jam: document.getElementById('fJam').value,
            lampiran: lampiran
        };
        if (data.judul === '') { alert('Judul tugas wajib diisi!'); return; }

        if (editIndex >= 0) {
            var lama = tugas[editIndex];
            data.siswa = (lama.kelas === km.kelas) ? lama.siswa : buatRoster(kmIdx);
            tugas[editIndex] = data;
            tampilBanner('Perubahan tugas berhasil disimpan.');
        } else {
            data.siswa = buatRoster(kmIdx);
            tugas.unshift(data);
            penilaianIdx++;     // indeks tugas lain bergeser satu
            tampilBanner('Tugas berhasil diterbitkan.');
        }
        resetForm();
        render();
        bukaSeksi('dashboard');
    });

    /* ---------- Navigasi ---------- */
    function bukaSeksi(nama) {
        document.querySelectorAll('.side-link').forEach(function (x) {
            x.classList.toggle('active', x.dataset.seksi === nama);
        });
        document.querySelectorAll('.seksi').forEach(function (s) {
            s.classList.toggle('d-none', s.id !== 'seksi-' + nama);
        });
        document.getElementById('judulHalaman').textContent = judulSeksi[nama];
        document.getElementById('btnKembali').classList.toggle('d-none', nama !== 'buat' && nama !== 'penilaian' && nama !== 'rekap');
    }
    function pindah(nama) {
        if (nama === 'buat') {
            resetForm();      // buka form kosong untuk tugas baru
            bukaSeksi('buat');
        } else if (nama === 'penilaian') {
            bukaPenilaian(penilaianIdx >= 0 && penilaianIdx < tugas.length ? penilaianIdx : tugasDefault());
        } else if (nama === 'rekap') {
            renderRekap();
            bukaSeksi('rekap');
        } else {
            bukaSeksi(nama);
        }
    }
    document.querySelectorAll('.side-link').forEach(function (b) {
        b.addEventListener('click', function () { pindah(b.dataset.seksi); });
    });
    document.querySelectorAll('[data-ke]').forEach(function (b) {
        b.addEventListener('click', function () { pindah(b.dataset.ke); });
    });
    document.getElementById('btnKembali').addEventListener('click', function () {
        resetForm();
        bukaSeksi('dashboard');
    });

    // Filter kelas di dashboard
    document.querySelectorAll('#filterKelas .filter-btn').forEach(function (b) {
        b.addEventListener('click', function () {
            filterAktif = b.dataset.filter;
            document.querySelectorAll('#filterKelas .filter-btn').forEach(function (x) {
                x.classList.toggle('active', x === b);
            });
            render();
        });
    });

    /* ---------- Rekap Nilai & Ekspor Excel ---------- */
    function labelTugas(t) {
        var l = t.judul.split(':')[0].trim();
        return l.length > 18 ? l.slice(0, 17) + '…' : l;
    }

    // Susun data rekap untuk satu kelas (dan mata pelajaran)
    function dataRekap(kelas, mapel) {
        var daftar = [];
        tugas.forEach(function (t, i) {
            if (t.kelas === kelas && (mapel === 'semua' || t.mapel === mapel)) daftar.push({ t: t, i: i });
        });
        daftar.forEach(function (x) {
            var m = /^Tugas\s+(\d+)/i.exec(x.t.judul);
            x.kunci = m ? parseInt(m[1], 10) : 1000 + x.i;
        });
        daftar.sort(function (a, b) { return a.kunci - b.kunci; });

        var namaSiswa = {}, urut = [];
        daftar.forEach(function (x) {
            x.t.siswa.forEach(function (s) {
                if (!namaSiswa[s.nisn]) { namaSiswa[s.nisn] = s.nama; urut.push(s.nisn); }
            });
        });
        urut.sort(function (a, b) { return namaSiswa[a].localeCompare(namaSiswa[b]); });

        var baris = [], jumlahRata = 0, nRata = 0, tuntas = 0;
        urut.forEach(function (nisn) {
            var sel = [], total = 0, n = 0;
            daftar.forEach(function (x) {
                var s = null;
                x.t.siswa.forEach(function (y) { if (y.nisn === nisn) s = y; });
                if (!s) {
                    sel.push({ tipe: 'tidak' });
                } else if (s.status === 'dinilai') {
                    sel.push({ tipe: 'nilai', v: s.nilai });
                    total += s.nilai; n++;
                } else if (s.status === 'belum') {
                    sel.push({ tipe: 'belum' });      // belum mengumpulkan = dihitung 0
                    n++;
                } else {
                    sel.push({ tipe: 'perlu' });      // menunggu dinilai = tidak dihitung
                }
            });
            var rata = n > 0 ? total / n : null;
            if (rata !== null) {
                jumlahRata += rata; nRata++;
                if (rata >= KKM) tuntas++;
            }
            baris.push({ nama: namaSiswa[nisn], nisn: nisn, sel: sel, rata: rata });
        });

        return {
            tugas: daftar.map(function (x) { return x.t; }),
            kolom: daftar.map(function (x) { return labelTugas(x.t); }),
            baris: baris,
            rataKelas: nRata > 0 ? jumlahRata / nRata : null,
            tuntas: tuntas,
            total: baris.length
        };
    }

    function isiPilihanKelas() {
        var sel = document.getElementById('rKelas');
        sel.innerHTML = '';
        var sudah = {};
        kelasMapel.forEach(function (km) {
            if (sudah[km.kelas]) return;
            sudah[km.kelas] = true;
            var o = document.createElement('option');
            o.value = km.kelas;
            o.textContent = km.kelas;
            sel.appendChild(o);
        });
    }
    function isiPilihanMapel() {
        var kelas = document.getElementById('rKelas').value;
        var daftar = [];
        kelasMapel.forEach(function (km) {
            if (km.kelas === kelas && daftar.indexOf(km.mapel) === -1) daftar.push(km.mapel);
        });
        var sel = document.getElementById('rMapel');
        sel.innerHTML = '';
        var o = document.createElement('option');
        o.value = 'semua';
        o.textContent = daftar.length === 1 ? daftar[0] + ' (Semua)' : 'Semua Mata Pelajaran';
        sel.appendChild(o);
        if (daftar.length > 1) {
            daftar.forEach(function (m) {
                var p = document.createElement('option');
                p.value = m;
                p.textContent = m;
                sel.appendChild(p);
            });
        }
    }

    function renderRekap() {
        var d = dataRekap(document.getElementById('rKelas').value, document.getElementById('rMapel').value);

        document.getElementById('rRata').textContent = d.rataKelas === null ? '-' : d.rataKelas.toFixed(1);
        document.getElementById('rTuntas').textContent = d.total > 0 ? d.tuntas + '/' + d.total : '-';
        document.getElementById('rTotal').textContent = d.tugas.length;
        document.getElementById('rKet').textContent =
            'Tuntas jika rata-rata ≥ KKM ' + KKM + '. Siswa yang belum mengumpulkan dihitung 0; ' +
            'pengumpulan yang belum dinilai ("…") belum dihitung.';
        document.getElementById('btnXlsx').disabled = d.tugas.length === 0;

        var head = document.getElementById('rHead');
        head.innerHTML = '';
        var kepala = ['Siswa', 'NISN'].concat(d.kolom, ['Rata-rata']);
        kepala.forEach(function (h, i) {
            head.appendChild(el('th', i < 2 ? '' : 'text-end', h));
        });

        var tb = document.getElementById('rBody');
        tb.innerHTML = '';
        d.baris.forEach(function (b) {
            var tr = el('tr', (b.rata !== null && b.rata < KKM) ? 'baris-belum' : '');
            tr.appendChild(el('td', 'fw-semibold small', b.nama));
            tr.appendChild(el('td', 'mono small text-secondary', b.nisn));
            b.sel.forEach(function (c) {
                var td = el('td', 'text-end mono small');
                if (c.tipe === 'nilai') {
                    td.textContent = c.v;
                } else if (c.tipe === 'perlu') {
                    td.textContent = '…';
                    td.title = 'Belum dinilai';
                } else {
                    td.textContent = '–';
                }
                tr.appendChild(td);
            });
            tr.appendChild(el('td', 'text-end mono fw-bold', b.rata === null ? '–' : b.rata.toFixed(1)));
            tb.appendChild(tr);
        });
        document.getElementById('rKosong').classList.toggle('d-none', d.tugas.length !== 0);
    }

    document.getElementById('rKelas').addEventListener('change', function () {
        isiPilihanMapel();
        renderRekap();
    });
    document.getElementById('rMapel').addEventListener('change', renderRekap);

    // Unduh rekap: .xlsx (SheetJS). Kalau library gagal dimuat, diunduh sebagai .csv
    function unduhXlsx() {
        var kelas = document.getElementById('rKelas').value;
        var mapel = document.getElementById('rMapel').value;
        var d = dataRekap(kelas, mapel);
        if (d.tugas.length === 0) { alert('Belum ada tugas untuk direkap.'); return; }

        var aoa = [['Siswa', 'NISN'].concat(d.kolom, ['Rata-rata'])];
        d.baris.forEach(function (b) {
            var r = [b.nama, b.nisn];
            b.sel.forEach(function (c) {
                if (c.tipe === 'nilai') r.push(c.v);
                else if (c.tipe === 'perlu') r.push('Belum dinilai');
                else r.push('Belum mengumpulkan');
            });
            r.push(b.rata === null ? '' : Math.round(b.rata * 10) / 10);
            aoa.push(r);
        });
        aoa.push([]);
        aoa.push(['Rata-rata Kelas', '', d.rataKelas === null ? '' : Math.round(d.rataKelas * 10) / 10]);
        aoa.push(['Siswa Tuntas', '', d.tuntas + '/' + d.total]);
        aoa.push(['KKM', '', KKM]);

        var nama = 'rekap_nilai_' + kelas.replace(/\s+/g, '_');

        if (typeof XLSX === 'undefined') {
            var csv = aoa.map(function (r) {
                return r.map(function (c) { return '"' + String(c).replace(/"/g, '""') + '"'; }).join(';');
            }).join('\r\n');
            var blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = nama + '.csv';
            document.body.appendChild(a);
            a.click();
            a.remove();
            tampilBanner('Library Excel tidak termuat (cek internet), rekap diunduh sebagai .csv.');
            return;
        }

        var ws = XLSX.utils.aoa_to_sheet(aoa);
        ws['!cols'] = [{ wch: 26 }, { wch: 12 }].concat(
            d.kolom.map(function () { return { wch: 18 }; }), [{ wch: 11 }]);
        var wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Rekap Nilai');
        XLSX.writeFile(wb, nama + '.xlsx');
        tampilBanner('Rekap ' + kelas + ' berhasil diunduh.');
    }
    document.getElementById('btnXlsx').addEventListener('click', unduhXlsx);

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
    penilaianIdx = tugasDefault();
    isiPilihanKelas();
    isiPilihanMapel();
    resetForm();
    render();
    if (location.hash === '#akun') {
        bukaSeksi('akun');
    }
</script>
</body>
</html>