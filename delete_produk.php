<?php
include 'config.php';
session_start();

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Cek apakah ada ID yang dikirim
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // keamanan: pastikan integer

    // Cek apakah produk benar-benar ada
    $cek = $conn->query("SELECT * FROM produk WHERE id_produk='$id'");
    if ($cek->num_rows > 0) {
        $conn->query("DELETE FROM produk WHERE id_produk='$id'");
        echo "<script>alert('✅ Produk berhasil dihapus!'); window.location='dashboard.php?page=produk';</script>";
    } else {
        echo "<script>alert('❌ Produk tidak ditemukan.'); window.location='dashboard.php?page=produk';</script>";
    }
} else {
    echo "<script>alert('ID produk tidak valid.'); window.location='dashboard.php?page=produk';</script>";
}
?>
