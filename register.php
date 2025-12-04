<?php
include 'config.php';
include 'generate_id.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? ''; // PLAINTEXT (tidak di-hash)
    $email    = trim($_POST['email'] ?? '');
    $telepon  = trim($_POST['telepon'] ?? '');
    $status   = $_POST['status'] ?? '';

    // Validasi sederhana
    if ($nama === '' || $username === '' || $password === '' || $email === '' || $telepon === '' || $status === '') {
        $error = "Semua field wajib diisi.";
    } else {
        // Cek username sudah ada atau belum
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username sudah dipakai, pilih yang lain.";
        } else {
            // Generate ID unik (contoh: USR001)
            $id = generateId($conn, 'users', 'id', 'USR');

            // === TIDAK DI-HASH (plaintext) ===
            $plainPassword = $password;

            // Insert data (password disimpan apa adanya)
            $ins = $conn->prepare("INSERT INTO users (id, nama, username, password, email, telepon, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $ins->bind_param("sssssss", $id, $nama, $username, $plainPassword, $email, $telepon, $status);

            if ($ins->execute()) {
                $success = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
            } else {
                $error = "Error registrasi: " . $ins->error;
            }
            $ins->close();
        }

        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - UMKM Desa Panjang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(to bottom right, #e3f2fd, #bbdefb);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Poppins', sans-serif;
}
.card {
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 30px;
    max-width: 500px;
    width: 100%;
}
.btn-primary { background-color: #0d47a1; border: none; }
.btn-primary:hover { background-color: #1565c0; }
h3 { color: #0d47a1; font-weight: 700; margin-bottom: 20px; }
</style>
</head>
<body>
<div class="card">
    <h3 class="text-center"><i class="bi bi-person-plus"></i> Registrasi Akun</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" name="nama" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" class="form-control" name="telepon" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status" required>
                <option value="">-- Pilih Status --</option>
                <option value="pemilik_usaha">Pemilik Usaha</option>
                <option value="staff_desa">Staff Desa</option>
                <!-- <option value="user">User</option> -->
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right"></i> Daftar Sekarang</button>
    </form>

    <div class="text-center mt-3">
        Sudah punya akun? <a href="login.php" class="text-primary fw-bold">Login di sini</a>
    </div>
</div>
</body>
</html>
