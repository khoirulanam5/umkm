<?php
session_start();
include 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $uid = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if (password_verify($old, $res['password'])) {
        $h = password_hash($new, PASSWORD_DEFAULT);
        $u = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $u->bind_param("si", $h, $uid);
        $u->execute();
        $msg = "Password berhasil diubah.";
        $u->close();
    } else $msg = "Password lama salah.";

    $stmt->close();
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Ganti Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h3>Ganti Password</h3>
<?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="POST">
    <div class="mb-3">
        <label>Password Lama</label>
        <input type="password" name="old_password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Password Baru</label>
        <input type="password" name="new_password" class="form-control" required>
    </div>
    <button class="btn btn-primary" type="submit">Ganti Password</button>
</form>
</div>
</body>
</html>
