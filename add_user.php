<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // lebih aman daripada md5
    $telepon = trim($_POST['telepon']);
    $status = $_POST['status'];

    // Cek username biar tidak ganda
    $cek = $conn->prepare("SELECT id FROM user WHERE username = ?");
    $cek->bind_param("s", $username);
    $cek->execute();
    $res = $cek->get_result();
    if ($res->num_rows > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.history.back();</script>";
        exit;
    }

    // Simpan user baru
    $stmt = $conn->prepare("INSERT INTO user (nama, username, password, telepon, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama, $username, $password, $telepon, $status);
    $stmt->execute();

    echo "<script>alert('User berhasil ditambahkan!'); window.location='dashboard_user.php';</script>";
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Tambah User Baru</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #f0f6fa;
    font-family: 'Poppins', sans-serif;
}
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.card-header {
    background: linear-gradient(90deg, #0077b6, #00b4d8);
    color: white;
    font-weight: 600;
}
.btn-primary {
    background-color: #00b4d8;
    border: none;
}
.btn-primary:hover {
    background-color: #0096c7;
}
</style>
</head>
<body>
<div class="container mt-5">
    <div class="card mx-auto" style="max-width:600px;">
        <div class="card-header text-center">
            <h4>Tambah User Baru</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nomor Telepon</label>
                    <input type="text" name="telepon" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Status Pengguna</label>
                    <select name="status" class="form-select" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="staff_desa">Staff Desa</option>
                        <option value="pemilik_usaha">Pemilik Usaha</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">💾 Simpan User</button>
                <a href="dashboard_user.php" class="btn btn-secondary mt-2 w-100">⬅️ Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
