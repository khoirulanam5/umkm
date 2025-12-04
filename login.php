<?php
session_start();
include 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Isi username dan password.";
    } else {
        // Ambil user berdasarkan username
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $user = $res->fetch_assoc();

            $stored = $user['password'] ?? '';

            $login_ok = false;

            // Coba match bcrypt/argon2 hash dulu (jika memang disimpan hashed)
            if ($stored !== '' && password_verify($password, $stored)) {
                $login_ok = true;
            } else {
                // Fallback: cocokkan plain text (untuk data latihan / mahasiswa)
                if ($stored !== '' && $password === $stored) {
                    $login_ok = true;

                    // ===== OPSIONAL: upgrade otomatis ke hash =====
                    // Jika ingin mulai mengamankan password plaintext setelah user login,
                    // aktifkan blok di bawah ini sehingga password plaintext akan di-hash
                    // dan di-update ke database.
                    //
                    // $newHash = password_hash($password, PASSWORD_DEFAULT);
                    // $upd = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
                    // $upd->bind_param("ss", $newHash, $username);
                    // $upd->execute();
                    // $upd->close();
                    //
                    // Jika kamu tidak ingin otomatis meng-hash, biarkan komentar tersebut.
                }
            }

            if ($login_ok) {
                // Gunakan id_user jika ada, kalau tidak gunakan id (kompatibilitas)
                $userId = $user['id_user'] ?? $user['id'] ?? null;

                $_SESSION['user_id']  = $userId;
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama']     = $user['nama'];
                $_SESSION['status']   = $user['status'];

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "⚠️ Password salah!";
            }
        } else {
            $error = "⚠️ Username tidak ditemukan!";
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
<title>Login - UMKM Desa Panjang</title>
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
.login-card {
    background: #ffffff;
    border-radius: 15px;
    padding: 40px;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
}
.login-card h3 { color: #0d47a1; font-weight: 700; }
.btn-primary { background-color: #0d47a1; border: none; transition: 0.2s; }
.btn-primary:hover { background-color: #1565c0; }
.form-control { border-radius: 10px; padding: 10px; }
.footer-text { font-size: 0.9rem; color: #6b7280; }
.logo { font-size: 3rem; color: #0d47a1; }
.alert { border-radius: 10px; }
</style>
</head>
<body>
<div class="login-card">
    <div class="mb-3"><i class="bi bi-shop logo"></i></div>
    <h3 class="mb-2">Login UMKM Desa Panjang</h3>
    <p class="text-muted mb-4">Masuk untuk mengelola usaha Anda</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger py-2"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3 text-start">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required placeholder="Masukkan username...">
        </div>
        <div class="mb-3 text-start">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required placeholder="Masukkan password...">
        </div>
        <button type="submit" class="btn btn-primary w-100 mb-3">Masuk</button>
        <div class="footer-text">
            Belum punya akun? 
            <a href="register.php" class="text-decoration-none text-primary fw-bold">Daftar</a><br>
            <a href="index.php" class="text-decoration-none text-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </form>
</div>
</body>
</html>
