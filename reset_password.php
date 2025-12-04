<?php
include 'config.php';

// Ganti password user tertentu
$username = 'admin';       // username target
$passwordBaru = '123456'; // password baru yang ingin dipakai

$hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password='$hash' WHERE username='$username'";
if ($conn->query($sql)) {
    echo "Password berhasil direset. Login dengan: $username / $passwordBaru";
} else {
    echo "Gagal reset password: " . $conn->error;
}
?>
