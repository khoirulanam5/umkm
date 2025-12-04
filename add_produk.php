<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$status = $_SESSION['status'];

// Ambil data UMKM pemilik usaha
if ($status === 'pemilik_usaha') {
    $cek_umkm = $conn->prepare("SELECT id FROM umkm_data WHERE user_id = ?");
    $cek_umkm->bind_param("i", $user_id);
    $cek_umkm->execute();
    $res = $cek_umkm->get_result();
    $umkm = $res->fetch_assoc();

    if (!$umkm) {
        echo "<script>alert('Anda belum memiliki data UMKM. Silakan ajukan terlebih dahulu.'); window.location='ajuan_umkm.php';</script>";
        exit;
    }

    $id_umkm = $umkm['id'];
} else {
    // Staff Desa dapat memilih UMKM
    $id_umkm = isset($_POST['id_umkm']) ? intval($_POST['id_umkm']) : 0;
}

// Proses Simpan Produk
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_produk']);
    $harga = floatval($_POST['harga']);
    $deskripsi = trim($_POST['deskripsi']);
    $kategori = isset($_POST['kategori']) ? implode(', ', $_POST['kategori']) : '';

    // Upload foto
    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $nama_file = time() . "_" . basename($_FILES['foto']['name']);
        $target_dir = "uploads/";
        $target_path = $target_dir . $nama_file;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_path)) {
            $foto = $nama_file;
        }
    }

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO produk (id_umkm, nama_produk, harga, deskripsi, kategori, foto) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isdsss", $id_umkm, $nama, $harga, $deskripsi, $kategori, $foto);
    $stmt->execute();

    echo "<script>alert('Produk berhasil ditambahkan!'); window.location='dashboard.php?page=produk';</script>";
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Tambah Produk UMKM</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: #f2f7fb;
        font-family: 'Poppins', sans-serif;
    }
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .card-header {
        background: linear-gradient(90deg, #00b4d8, #0077b6);
        color: white;
        font-weight: 600;
    }
    .btn-success {
        background-color: #00b4d8;
        border: none;
    }
    .btn-success:hover {
        background-color: #0096c7;
    }
</style>
</head>
<body>
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-header text-center">
            <h4>Tambah Produk UMKM</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($status === 'staff_desa'): ?>
                    <div class="mb-3">
                        <label for="id_umkm" class="form-label">Pilih UMKM</label>
                        <select name="id_umkm" class="form-select" required>
                            <option value="">-- Pilih UMKM --</option>
                            <?php
                            $umkm_list = $conn->query("SELECT id, nama_usaha FROM umkm_data ORDER BY nama_usaha ASC");
                            while ($u = $umkm_list->fetch_assoc()) {
                                echo "<option value='{$u['id']}'>{$u['nama_usaha']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Harga (Rp)</label>
                    <input type="number" step="0.01" name="harga" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Kategori Produk</label><br>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" name="kategori[]" value="Makanan" class="form-check-input">
                        <label class="form-check-label">Makanan</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" name="kategori[]" value="Minuman" class="form-check-input">
                        <label class="form-check-label">Minuman</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="checkbox" name="kategori[]" value="Kerajinan" class="form-check-input">
                        <label class="form-check-label">Kerajinan</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Foto Produk</label>
                    <input type="file" name="foto" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">💾 Simpan Produk</button>
                <a href="dashboard.php?page=produk" class="btn btn-secondary mt-2 w-100">⬅️ Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
