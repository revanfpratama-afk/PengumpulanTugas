<?php
session_start();
require_once __DIR__ . '/koneksi.php';

// Kalau sudah login, langsung arahkan sesuai peran
if (isset($_SESSION['user']['role'])
    && in_array($_SESSION['user']['role'], ['siswa', 'guru', 'admin'])) {
    header("Location: " . $_SESSION['user']['role'] . "/index.php");
    exit;
}

$min_password  = 1;      // panjang minimal password (naikkan ke 6 kalau sudah selesai belajar)
$error_message = "";
$role_aktif    = "siswa";

if (isset($_POST['nama'], $_POST['email'], $_POST['password'], $_POST['konfirmasi'], $_POST['role'])) {
    $nama       = trim($_POST['nama']);
    $email      = trim($_POST['email']);
    $nisn       = trim($_POST['nisn'] ?? '');
    $password   = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];
    $role       = $_POST['role'];
    $role_aktif = $role;

    // Admin tidak boleh daftar sendiri
    if (!in_array($role, ['siswa', 'guru'])) {
        $error_message = "Peran tidak valid!";
    } elseif ($nama === '') {
        $error_message = "Nama wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Format email tidak valid!";
    } elseif ($role === 'siswa' && !preg_match('/^[0-9]{5,20}$/', $nisn)) {
        $error_message = "NISN harus berupa angka (5-20 digit)!";
    } elseif (strlen($password) < $min_password) {
        $error_message = "Kata sandi minimal $min_password karakter!";
    } elseif ($password !== $konfirmasi) {
        $error_message = "Konfirmasi kata sandi tidak sama!";
    } else {
        if ($role !== 'siswa') {
            $nisn = null;   // guru tidak punya NISN
        }

        // Cek email / NISN sudah dipakai atau belum
        $cek = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE email = ? OR nisn = ?");
        mysqli_stmt_bind_param($cek, "ss", $email, $nisn);
        mysqli_stmt_execute($cek);
        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {
            $error_message = "Email atau NISN sudah terdaftar!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO users (nama, nisn, email, password, role) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sssss", $nama, $nisn, $email, $hash, $role);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>
                        alert('Pendaftaran berhasil, silakan login!');
                        document.location.href='login.php';
                      </script>";
                exit;
            } else {
                $error_message = "Pendaftaran gagal, silakan coba lagi!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Sistem Pengumpulan Tugas</title>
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
    <div class="row align-items-center min-vh-100 g-5 py-4">

        <!-- Kiri: judul -->
        <div class="col-lg-5">
            <div class="logo-spt d-flex flex-column align-items-center justify-content-center mb-3">
                <span class="fs-3">📋</span><small class="fw-semibold">SPT</small>
            </div>
            <h2 class="judul">Sistem Pengumpulan Tugas</h2>
            <p class="text-secondary">
                Buat akun baru sesuai peran Anda untuk mulai mengakses tugas, penilaian, dan monitoring kelas.
            </p>
        </div>

        <!-- Kanan: form -->
        <div class="col-lg-7">
            <div class="card border shadow-sm">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-3">Pendaftaran Akun</h4>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="fw-semibold">Daftar sebagai</label>
                        <span class="badge text-bg-light border font-monospace">
                            Aktif: <span id="labelAktif">Siswa</span>
                        </span>
                    </div>

                    <div class="btn-group w-100 mb-3 border rounded p-1 bg-light" role="group">
                        <button type="button" class="btn role-btn" data-role="siswa">Siswa</button>
                        <button type="button" class="btn role-btn" data-role="guru">Guru</button>
                    </div>

                    <?php if ($error_message): ?>
                        <div class="alert alert-danger py-2 text-center">
                            <?php echo htmlspecialchars($error_message); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <input type="hidden" name="role" id="inputRole" value="<?php echo htmlspecialchars($role_aktif); ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control form-control-lg" required
                                   value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                        </div>

                        <div class="mb-3" id="boxNisn">
                            <label class="form-label fw-semibold">NISN</label>
                            <input type="text" name="nisn" id="inputNisn" class="form-control form-control-lg"
                                   inputmode="numeric"
                                   value="<?php echo isset($_POST['nisn']) ? htmlspecialchars($_POST['nisn']) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" required
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kata Sandi</label>
                            <div class="input-group input-group-lg">
                                <input type="password" name="password" id="password" class="form-control" required>
                                <button type="button" class="btn btn-outline-secondary" id="toggleSandi">👁</button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Konfirmasi Kata Sandi</label>
                            <input type="password" name="konfirmasi" id="konfirmasi" class="form-control form-control-lg" required>
                        </div>

                        <button type="submit" class="btn btn-utama btn-lg w-100" id="tombolDaftar">Daftar sebagai Siswa</button>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        <a href="login.php" class="fw-semibold">Sudah punya akun? Login</a>
                    </p>

                </div>
            </div>
        </div>

    </div>
</div>

<script>
function pilihRole(role) {
    const nama = role === 'guru' ? 'Guru' : 'Siswa';
    document.getElementById('inputRole').value = role;
    document.getElementById('labelAktif').textContent = nama;
    document.getElementById('tombolDaftar').textContent = 'Daftar sebagai ' + nama;

    // NISN hanya untuk siswa
    const box   = document.getElementById('boxNisn');
    const input = document.getElementById('inputNisn');
    box.style.display = role === 'siswa' ? '' : 'none';
    input.required    = role === 'siswa';
    input.disabled    = role !== 'siswa';

    document.querySelectorAll('.role-btn').forEach(b =>
        b.classList.toggle('active', b.dataset.role === role));
}

document.querySelectorAll('.role-btn').forEach(b =>
    b.addEventListener('click', () => pilihRole(b.dataset.role)));

document.getElementById('toggleSandi').addEventListener('click', () => {
    const p = document.getElementById('password');
    const k = document.getElementById('konfirmasi');
    const tipe = p.type === 'password' ? 'text' : 'password';
    p.type = tipe;
    k.type = tipe;
});

pilihRole(document.getElementById('inputRole').value);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>