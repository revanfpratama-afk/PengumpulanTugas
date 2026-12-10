<?php
session_start();
require_once __DIR__ . '/koneksi.php';

// Kalau sudah login, langsung arahkan sesuai peran
if (isset($_SESSION['user']['role'])
    && in_array($_SESSION['user']['role'], ['siswa', 'guru', 'admin'])) {
    header("Location: " . $_SESSION['user']['role'] . "/index.php");
    exit;
}

$error_message = "";
$role_aktif = "siswa";

if (isset($_POST['identitas'], $_POST['password'], $_POST['role'])) {
    $identitas = trim($_POST['identitas']);
    $password  = $_POST['password'];
    $role      = $_POST['role'];
    $role_aktif = $role;

    if (!in_array($role, ['siswa', 'guru', 'admin'])) {
        $error_message = "Peran tidak valid!";
    } else {
        $stmt = mysqli_prepare($koneksi,
            "SELECT * FROM users WHERE (email = ? OR nisn = ? OR nip = ?) AND role = ?");
        mysqli_stmt_bind_param($stmt, "ssss", $identitas, $identitas, $identitas, $role);
        mysqli_stmt_execute($stmt);
        $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($data && password_verify($password, $data['password'])) {
            if (($data['status'] ?? 'aktif') === 'nonaktif') {
                $error_message = "Akun Anda dinonaktifkan. Hubungi admin.";
            } else {
                unset($data['password']);   // hash sandi tidak perlu disimpan di session
                session_regenerate_id(true);
                $_SESSION['user'] = $data;
                header("Location: $role/index.php");
                exit;
            }
        } else {
            $error_message = "Akun atau kata sandi salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sistem Pengumpulan Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .logo-spt { width: 96px; height: 96px; background: #0038b0; color: #ffc107;
                    border: 3px solid #b8860b; border-radius: 12px; }
        .judul    { color: #0038b0; font-weight: 700; }
        .btn-utama{ background: #0038b0; border-color: #0038b0; color: #fff; }
        .btn-utama:hover { background: #002d8f; color: #fff; }
        .role-btn.active { background: #0038b0 !important; color: #fff !important; }
    </style>
</head>
<body class="bg-white">
<div class="container">
    <div class="row align-items-center min-vh-100 g-5">

        <!-- Kiri: judul -->
        <div class="col-lg-5">
            <div class="logo-spt d-flex flex-column align-items-center justify-content-center mb-3">
                <span class="fs-3">📋</span><small class="fw-semibold">SPT</small>
            </div>
            <h2 class="judul">Sistem Pengumpulan Tugas</h2>
            <p class="text-secondary">
                Masuk sesuai peran untuk mengakses tugas, penilaian, dan monitoring kelas dalam satu portal terpadu.
            </p>
        </div>

        <!-- Kanan: form -->
        <div class="col-lg-7">
            <div class="card border shadow-sm">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="fw-semibold">Pilih Peran (Role)</label>
                        <span class="badge text-bg-light border font-monospace">
                            Aktif: <span id="labelAktif">Siswa</span>
                        </span>
                    </div>

                    <div class="btn-group w-100 mb-3 border rounded p-1 bg-light" role="group">
                        <button type="button" class="btn role-btn" data-role="siswa">Siswa</button>
                        <button type="button" class="btn role-btn" data-role="guru">Guru</button>
                        <button type="button" class="btn role-btn" data-role="admin">Admin</button>
                    </div>

                    <div class="alert alert-primary py-2 small" id="infoAkses"></div>

                    <?php if ($error_message): ?>
                        <div class="alert alert-danger py-2 text-center">
                            <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="role" id="inputRole" value="<?php echo htmlspecialchars($role_aktif); ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold" id="labelIdentitas">NISN / Email Siswa</label>
                            <input type="text" name="identitas" class="form-control form-control-lg" required
                                   value="<?php echo isset($_POST['identitas']) ? htmlspecialchars($_POST['identitas']) : ''; ?>">
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-semibold">Kata Sandi</label>
                            <div class="input-group input-group-lg">
                                <input type="password" name="password" id="password" class="form-control" required>
                                <button type="button" class="btn btn-outline-secondary" id="toggleSandi">👁</button>
                            </div>
                        </div>

                        <div class="text-end mb-3">
                            <a href="#" class="small fw-semibold">Lupa sandi?</a>
                        </div>

                        <button type="submit" class="btn btn-utama btn-lg w-100" id="tombolMasuk">Masuk sebagai Siswa</button>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        <a href="daftar.php" class="fw-semibold">Belum punya akun? Daftar</a>
                    </p>

                </div>
            </div>
        </div>

    </div>
</div>

<script>
const info = {
    siswa: { nama: 'Siswa', label: 'NISN / Email Siswa', akses: 'Akses: Lihat daftar tugas, kumpul berkas, dan cek nilai.' },
    guru:  { nama: 'Guru',  label: 'NIP / Email Guru',   akses: 'Akses: Buat tugas, periksa pengumpulan, dan beri nilai.' },
    admin: { nama: 'Admin', label: 'Email Admin',        akses: 'Akses: Kelola pengguna, kelas, dan seluruh data sistem.' }
};

function pilihRole(role) {
    document.getElementById('inputRole').value = role;
    document.getElementById('labelAktif').textContent = info[role].nama;
    document.getElementById('labelIdentitas').textContent = info[role].label;
    document.getElementById('infoAkses').textContent = info[role].akses;
    document.getElementById('tombolMasuk').textContent = 'Masuk sebagai ' + info[role].nama;
    document.querySelectorAll('.role-btn').forEach(b =>
        b.classList.toggle('active', b.dataset.role === role));
}

document.querySelectorAll('.role-btn').forEach(b =>
    b.addEventListener('click', () => pilihRole(b.dataset.role)));

document.getElementById('toggleSandi').addEventListener('click', () => {
    const p = document.getElementById('password');
    p.type = p.type === 'password' ? 'text' : 'password';
});

pilihRole(document.getElementById('inputRole').value);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>