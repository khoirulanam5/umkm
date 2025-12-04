<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include 'config.php';
include 'generate_id.php'; // 🔹 fungsi generateId()

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil id_pengajuan UMKM milik user
$q_pengajuan = $conn->query("SELECT id_pengajuan, nama_usaha FROM pengajuan WHERE user_id='$user_id'");
$data_pengajuan = $q_pengajuan->fetch_assoc();
$id_pengajuan = $data_pengajuan['id_pengajuan'] ?? null;
$nama_usaha = $data_pengajuan['nama_usaha'] ?? '-';

// --- Tambah data galeri ---
if (isset($_POST['tambah'])) {
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);

    if ($id_pengajuan === null) {
        echo "<script>alert('❌ Anda belum memiliki pengajuan UMKM!'); window.location='dashboard.php?page=ajuan';</script>";
        exit;
    }

    if (!empty($_FILES['file_media']['name'])) {
        $file = $_FILES['file_media']['name'];
        $tmp = $_FILES['file_media']['tmp_name'];
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','mp4','mov'];

        if (!in_array($ext, $allowed)) {
            echo "<script>alert('⚠️ Format file tidak didukung! (Gunakan: JPG, PNG, GIF, MP4, MOV)');</script>";
        } else {
            // 🔹 Generate ID unik untuk galeri
            $id_galeri = generateId($conn, 'galeri', 'id_galeri', 'GLR');

            // 🔹 Simpan file
            $nama_file = time() . '_' . $file;
            move_uploaded_file($tmp, "uploads/" . $nama_file);

            // 🔹 Simpan ke database
            $stmt = $conn->prepare("INSERT INTO galeri (id_galeri, id_pengajuan, judul, deskripsi, file_media, tanggal_upload) 
                                    VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("sssss", $id_galeri, $id_pengajuan, $judul, $deskripsi, $nama_file);

            if ($stmt->execute()) {
                echo "<script>alert('✅ Galeri berhasil ditambahkan dengan ID $id_galeri!'); window.location='galeri_user.php';</script>";
            } else {
                echo "<script>alert('❌ Gagal menyimpan data: " . addslashes($stmt->error) . "');</script>";
            }
            $stmt->close();
        }
    } else {
        echo "<script>alert('⚠️ Silakan pilih file terlebih dahulu!');</script>";
    }
}

// --- Hapus galeri ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $cek = $conn->prepare("SELECT file_media FROM galeri WHERE id_galeri=? AND id_pengajuan=?");
    $cek->bind_param("ss", $id, $id_pengajuan);
    $cek->execute();
    $res = $cek->get_result();

    if ($res && $res->num_rows > 0) {
        $data = $res->fetch_assoc();
        $file_path = "uploads/" . $data['file_media'];
        if (file_exists($file_path)) unlink($file_path);
        $conn->query("DELETE FROM galeri WHERE id_galeri='$id'");
        echo "<script>alert('🗑️ Data galeri berhasil dihapus!'); window.location='galeri_user.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Galeri UMKM Saya</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4 mb-5">
  <h3 class="text-primary">🖼️ Galeri UMKM Saya</h3>
  <p><b>Nama Usaha:</b> <?= htmlspecialchars($nama_usaha) ?></p>

  <!-- Form Tambah Galeri -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white fw-bold">Tambah Galeri Baru</div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label>Judul</label>
          <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="2"></textarea>
        </div>
        <div class="mb-3">
          <label>Upload Foto</label>
          <input type="file" name="file_media" class="form-control" accept="image/*" required>
        </div>
        <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
      </form>
    </div>
  </div>

  <!-- Daftar Galeri -->
  <div class="row">
    <?php
    $galeri = $conn->query("SELECT * FROM galeri WHERE id_pengajuan='$id_pengajuan' ORDER BY tanggal_upload DESC");
    if ($galeri && $galeri->num_rows > 0):
      while($g = $galeri->fetch_assoc()):
    ?>
      <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
          <?php if (!empty($g['file_media'])): ?>
            <img src="uploads/<?= htmlspecialchars($g['file_media']) ?>" class="card-img-top" style="height:180px;object-fit:cover;">
          <?php endif; ?>
          <div class="card-body p-2">
            <h6 class="fw-bold"><?= htmlspecialchars($g['judul']) ?></h6>
            <p class="small text-muted mb-1"><?= htmlspecialchars($g['tanggal_upload']) ?></p>
            <p class="small"><?= htmlspecialchars($g['deskripsi']) ?></p>
            <a href="?hapus=<?= $g['id_galeri'] ?>" onclick="return confirm('Yakin ingin menghapus foto ini?')" class="btn btn-sm btn-danger">Hapus</a>
          </div>
        </div>
      </div>
    <?php endwhile; else: ?>
      <div class="alert alert-info">Belum ada galeri yang diunggah.</div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
