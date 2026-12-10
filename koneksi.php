<?php
$koneksi = mysqli_connect("localhost", "root", "", "pengumpulan_tugas");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>