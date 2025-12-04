<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include 'config.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? '-';
$status = $_SESSION['status'] ?? 'user';

// Query: hanya tampilkan UMKM milik user yang disetujui staff
$sql = "SELECT p.*, u.nama AS nama_pemilik 
        FROM pengajuan p
        JOIN users u ON p.user_id = u.id
        WHERE p.user_id = '$user_id' AND p.status_validasi = 'disetujui'
        ORDER BY p.tanggal_pengajuan DESC";

$result = $conn->query($sql);
if (!$result) {
    die("Query Error: " . $conn->error);
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard UMKM Saya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(180deg, #e0f7fa, #f1f8e9);
    font-family: 'Poppins', sans-serif;
}
.navbar {
    background: linear-gradient(90deg, #00796b, #004d40);
}
.navbar .nav-link, .navbar .navbar-brand {
    color: #ffffff !important;
}
.card {
    border-radius: 15px;
    transition: all 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
.produk-box {
    background-color: #e8f5e9;
    border-radius: 10px;
    padding: 10px;
    margin-bottom: 10px;
}
footer {
    background: linear-gradient(90deg, #004d40, #00695c);
    color: white;
    text-align: center;
    padding: 15px;
    margin-top: 50px;
    border-radius: 25px 25px 0 0;
}
</style>
</head>

<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#"><i class="bi bi-shop"></i> Dashboard UMKM</a>
    <div>
      <span class="text-light me-3">👋 Hai, <b><?= htmlspecialchars($username) ?></b></span>
      <a href="dashboard.php?page=ajuan" class="btn btn-outline-light btn-sm">Ajukan UMKM</a>
      <a href="dashboard.php?page=produk" class="btn btn-outline-light btn-sm">Kelola Produk</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<!-- Daftar UMKM yang Disetujui -->
<section class="container my-5">
  <h3 class="text-success text-center mb-4 fw-bold">UMKM Saya yang Disetujui</h3>
  <div class="row">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($umkm = $result->fetch_assoc()): ?>
        <?php $id_pengajuan = $umkm['id_pengajuan']; ?>
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h5 class="card-title text-primary"><i class="bi bi-shop-window"></i> <?= htmlspecialchars($umkm['nama_usaha']) ?></h5>
              <p><b>Kategori:</b> <?= htmlspecialchars($umkm['kategori_usaha'] ?? '-') ?></p>
              <p><b>Alamat:</b> <?= htmlspecialchars($umkm['alamat_usaha'] ?? '-') ?></p>
              <p><b>Tanggal Pengajuan:</b> <?= htmlspecialchars($umkm['tanggal_pengajuan'] ?? '-') ?></p>
              <p><b>Status Validasi:</b> 
                <span class="badge bg-success">Disetujui</span>
              </p>

              <!-- Produk UMKM -->
              <?php
              $produkQuery = $conn->query("SELECT p.*, j.nama_jenis 
                                          FROM produk p 
                                          LEFT JOIN jenis_produk j ON p.id_jenis = j.id_jenis 
                                          WHERE p.id_pengajuan = '$id_pengajuan'");
              ?>
              <hr>
              <h6 class="text-muted"><i class="bi bi-box-seam"></i> Produk:</h6>
              <?php if ($produkQuery && $produkQuery->num_rows > 0): ?>
                <?php while ($p = $produkQuery->fetch_assoc()): ?>
                  <div class="produk-box">
                    <?php if (!empty($p['foto'])): ?>
                      <img src="uploads/<?= htmlspecialchars($p['foto']) ?>" 
                           class="img-fluid mb-2 rounded" 
                           style="height:130px; object-fit:cover; width:100%;" 
                           alt="<?= htmlspecialchars($p['nama_produk']) ?>">
                    <?php endif; ?>
                    <b><?= htmlspecialchars($p['nama_produk']) ?></b><br>
                    <small><?= htmlspecialchars($p['deskripsi'] ?? '-') ?></small><br>
                    <span class="badge bg-secondary"><?= htmlspecialchars($p['nama_jenis'] ?? 'Tanpa Jenis') ?></span><br>
                    <span class="text-success fw-bold">Rp<?= number_format($p['harga'], 0, ',', '.') ?></span>
                  </div>
                <?php endwhile; ?>
              <?php else: ?>
                <p class="text-muted"><i>Tidak ada produk ditambahkan.</i></p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="alert alert-info text-center">Belum ada UMKM Anda yang disetujui oleh staff.</div>
    <?php endif; ?>
  </div>
</section>

<footer>
  <p>© 2025 UMKM Desa Panjang | Dashboard User</p>
</footer>

</body>
</html>
