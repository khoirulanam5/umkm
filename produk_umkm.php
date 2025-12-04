<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'config.php';

// --- CEK LOGIN ---
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Ambil data user
$user_id = $_SESSION['user_id'];
$user_status = $_SESSION['status'];

// --- Jika pemilik usaha, tampilkan produk miliknya ---
if ($user_status === 'pemilik_usaha') {
    $sql_umkm = $conn->prepare("SELECT * FROM umkm_data WHERE user_id = ?");
    $sql_umkm->bind_param("i", $user_id);
    $sql_umkm->execute();
    $umkm = $sql_umkm->get_result()->fetch_assoc();

    if (!$umkm) {
        echo "<div style='text-align:center; margin-top:50px;'>
                <h4>Anda belum mengajukan data UMKM.</h4>
                <a href='ajuan_umkm.php' class='btn btn-primary mt-3'>Ajukan UMKM</a>
              </div>";
        exit;
    }
    $umkm_id = $umkm['id'];
}
// --- Jika staff desa, bisa pilih UMKM lain ---
elseif ($user_status === 'staff_desa') {
    $umkm_id = isset($_GET['umkm_id']) ? intval($_GET['umkm_id']) : 0;
} else {
    header("Location: dashboard.php");
    exit;
}

// --- HAPUS PRODUK ---
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $conn->query("DELETE FROM produk WHERE id = $id");
    echo "<script>alert('Produk berhasil dihapus!'); window.location='dashboard.php?page=produk';</script>";
    exit;
}

// --- SIMPAN / UPDATE PRODUK ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_produk'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $id = $_POST['id'] ?? null;

    if ($id) {
        $stmt = $conn->prepare("UPDATE produk SET nama_produk=?, deskripsi=?, harga=? WHERE id=?");
        $stmt->bind_param("ssdi", $nama, $deskripsi, $harga, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO produk (umkm_id, nama_produk, deskripsi, harga) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issd", $umkm_id, $nama, $deskripsi, $harga);
    }
    $stmt->execute();
    echo "<script>alert('Data produk berhasil disimpan!'); window.location='dashboard.php?page=produk';</script>";
    exit;
}

// --- MODE EDIT PRODUK ---
$edit_produk = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $edit_produk = $conn->query("SELECT * FROM produk WHERE id = $id")->fetch_assoc();
}

// --- DAFTAR PRODUK ---
if ($user_status === 'staff_desa' && !$umkm_id) {
    $produks = $conn->query("SELECT p.*, u.nama_usaha FROM produk p 
                             JOIN umkm_data u ON p.umkm_id = u.id 
                             ORDER BY u.nama_usaha ASC");
} else {
    $produks = $conn->query("SELECT * FROM produk WHERE umkm_id = $umkm_id ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Produk</title>
    <link href="assets/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f8fb;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .card-header {
            font-weight: bold;
            background: linear-gradient(90deg, #00b4d8, #0077b6);
            color: white;
        }
        .btn-primary {
            background: #00b4d8;
            border: none;
        }
        .btn-primary:hover {
            background: #0096c7;
        }
        .btn-danger {
            background: #dc3545;
            border: none;
        }
    </style>
</head>
<body class="container mt-5 mb-5">

    <div class="card mb-4">
        <div class="card-header">
            <h4><?= ($user_status === 'pemilik_usaha') ? "Kelola Produk - " . htmlspecialchars($umkm['nama_usaha']) : "Kelola Produk UMKM" ?></h4>
        </div>
        <div class="card-body">

            <!-- FORM TAMBAH / EDIT PRODUK -->
            <form method="POST" class="mb-4">
                <input type="hidden" name="id" value="<?= $edit_produk['id'] ?? '' ?>">
                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required value="<?= htmlspecialchars($edit_produk['nama_produk'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($edit_produk['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="mb-3">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" step="0.01" class="form-control" required value="<?= htmlspecialchars($edit_produk['harga'] ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <?= $edit_produk ? '💾 Update Produk' : '➕ Tambah Produk' ?>
                </button>
                <?php if ($edit_produk): ?>
                    <a href="dashboard.php?page=produk" class="btn btn-secondary mt-2 w-100">Batal</a>
                <?php endif; ?>
            </form>

            <!-- DAFTAR PRODUK -->
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <?php if ($user_status === 'staff_desa') echo "<th>Nama Usaha</th>"; ?>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if ($produks->num_rows > 0) {
                        while ($p = $produks->fetch_assoc()) {
                            echo "<tr>
                                <td>$no</td>";
                            if ($user_status === 'staff_desa') echo "<td>{$p['nama_usaha']}</td>";
                            echo "<td>{$p['nama_produk']}</td>
                                <td>{$p['deskripsi']}</td>
                                <td>Rp " . number_format($p['harga'], 0, ',', '.') . "</td>
                                <td>
                                    <a href='dashboard.php?page=produk&edit={$p['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                    <a href='dashboard.php?page=produk&hapus={$p['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin hapus produk ini?\")'>Hapus</a>
                                </td>
                            </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada produk.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="dashboard.php" class="btn btn-outline-primary">🏠 Kembali ke Dashboard</a>
</body>
</html>
