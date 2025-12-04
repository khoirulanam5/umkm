<?php
include 'config.php';
session_start();

// Pastikan hanya admin yang bisa menghapus user
if (!isset($_SESSION['ses_username']) || $_SESSION['ses_status'] != 'admin') {
    echo "<script>alert('Akses ditolak!'); window.location='login.php';</script>";
    exit;
}

// Validasi ID user
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // keamanan: pastikan angka

    // Cek apakah user ada
    $cek = $conn->query("SELECT * FROM user WHERE id='$id'");
    if ($cek->num_rows > 0) {
        $conn->query("DELETE FROM user WHERE id='$id'");
        echo "<script>alert('✅ User berhasil dihapus!'); window.location='dashboard_user.php';</script>";
    } else {
        echo "<script>alert('❌ User tidak ditemukan.'); window.location='dashboard_user.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak valid.'); window.location='dashboard_user.php';</script>";
}
?>
