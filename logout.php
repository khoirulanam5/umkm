<?php
session_start();

// Hapus semua data session
session_unset();
session_destroy();

// Arahkan langsung ke halaman utama
header("Location: index.php");
exit;
?>
