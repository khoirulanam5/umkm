<?php
include 'config.php';
session_start();

// ✅ Cek login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'pelaku_umkm') {
    header("Location: login.php");
    exit;
}

// ✅ Pastikan parameter id dikirim lewat URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ ID produk tidak ditemukan di URL!");
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// ✅ Ambil data produk berdasarkan ID & user
$result = $conn->query("SELECT * FROM produk WHERE id_produk='$id' AND user_id='$user_id'");
if ($result->num_rows == 0) {
    die("❌ Produk tidak ditemukan atau bukan milik Anda!");
}

$data = $result->fetch_assoc();

// ✅ Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $conn->real_escape_string($_POST['nama_produk']);
    $harga = $conn->real_escape_string($_POST['harga']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $kategori = isset($_POST['kategori']) ? implode(', ', $_POST['kategori']) : '';

    // ✅ Cek upload foto baru
    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $target = "uploads/" . basename($foto);

        // Validasi format file
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext)) {
            die("❌ Format file tidak diizinkan. Hanya JPG, PNG, atau GIF.");
        }

        // Simpan foto baru
        if (move_uploaded_file($tmp, $target)) {
            // Hapus foto lama
            if (!empty($data['foto']) && file_exists("uploads/" . $data['foto'])) {
                unlink("uploads/" . $data['foto']);
            }
        }
    } else {
        $foto = $data['foto']; // pakai foto lama
    }

    // ✅ Update data ke database
    $update = $conn->query("UPDATE produk SET 
        nama_produk='$nama', 
        harga='$harga', 
        deskripsi='$deskripsi', 
        kategori='$kategori', 
        foto='$foto'
        WHERE id_produk='$id' AND user_id='$user_id'
    ");

    if ($update) {
        echo "<script>alert('✅ Produk berhasil diubah!'); window.location='dashboard_produk.php';</script>";
    } else {
        echo "<script>alert('❌ Gagal mengubah produk.');</script>";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Edit Produk - UMKM Desa Panjang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #e3f2fd, #bbdefb);
            min-height: 100vh;
        }
        .container {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-top: 40px;
            max-width: 700px;
        }
        h3 {
            color: #0d47a1;
            font-weight: 600;
            margin-bottom: 25px;
        }
        label {
            font-weight: 500;
        }
        .btn-primary {
            background-color: #0d47a1;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1565c0;
        }
    </style>
</head>

<body>
<div class="container">
    <h3>✏️ Edit Produk UMKM</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" 
                value="<?php echo htmlspecialchars($data['nama_produk']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" 
                value="<?php echo htmlspecialchars($data['harga']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
        </div>
        <div class="mb-3">
            <label>Kategori Produk</label><br>
            <?php
            $kategori_terpilih = explode(', ', $data['kategori']);
            $opsi = ['Makanan', 'Minuman', 'Kerajinan'];
            foreach ($opsi as $k) {
                $checked = in_array($k, $kategori_terpilih) ? 'checked' : '';
                echo "<div class='form-check form-check-inline'>
                        <input class='form-check-input' type='checkbox' name='kategori[]' value='$k' $checked>
                        <label class='form-check-label'>$k</label>
                      </div>";
            }
            ?>
        </div>
        <div class="mb-3">
            <label>Foto Produk</label>
            <input type="file" name="foto" class="form-control">
            <?php if (!empty($data['foto'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($data['foto']); ?>" width="120" class="mt-2 rounded">
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
        <a href="dashboard_produk.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
