<?php
session_start();

if (isset($_SESSION['user']['role'])
    && in_array($_SESSION['user']['role'], ['siswa', 'guru', 'admin'])) {
    header("Location: " . $_SESSION['user']['role'] . "/index.php");
} else {
    header("Location: login.php");
}
exit;
