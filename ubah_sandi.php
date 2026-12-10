<?php
session_start();
require_once __DIR__ . '/koneksi.php';

if (!isset($_SESSION['user']['id_user'], $_SESSION['user']['role'])) {
    header("Location: login.php");
    exit;
}

$role    = $_SESSION['user']['role'];
$kembali = in_array($role, ['siswa', 'guru', 'admin']) ? "$role/index.php#akun" : "login.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $kembali");
    exit;
}

$id   = (int)$_SESSION['user']['id_user'];
$lama = $_POST['lama'] ?? '';
$baru = $_POST['baru'] ?? '';
$konf = $_POST['konfirmasi'] ?? '';
$pesan = '';

if ($baru === '') {
    $pesan = 'Kata sandi baru wajib diisi!';
} elseif ($baru !== $konf) {
    $pesan = 'Konfirmasi kata sandi tidak sama!';
} else {
    $stmt = mysqli_prepare($koneksi, "SELECT password FROM users WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$row || !password_verify($lama, $row['password'])) {
        $pesan = 'Kata sandi lama salah!';
    } else {
        $hash = password_hash($baru, PASSWORD_DEFAULT);
        $upd  = mysqli_prepare($koneksi, "UPDATE users SET password = ? WHERE id_user = ?");
        mysqli_stmt_bind_param($upd, "si", $hash, $id);

        if (mysqli_stmt_execute($upd)) {
            $_SESSION['user']['password'] = $hash;
            $pesan = 'Kata sandi berhasil diubah!';
        } else {
            $pesan = 'Gagal mengubah kata sandi, coba lagi.';
        }
    }
}

echo "<script>alert(" . json_encode($pesan) . "); document.location.href=" . json_encode($kembali) . ";</script>";