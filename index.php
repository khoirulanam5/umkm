<?php 
session_start();
include 'config.php';

// Cek login
$loggedIn = isset($_SESSION['username']);
$username = $loggedIn ? $_SESSION['username'] : '';
$user_id  = $loggedIn ? $_SESSION['user_id'] : null;
$status   = $loggedIn ? $_SESSION['status'] : null;

// Ambil kategori usaha untuk dropdown filter
$kategoriResult = $conn->query("SELECT DISTINCT kategori_usaha FROM pengajuan WHERE kategori_usaha != '' ORDER BY kategori_usaha ASC");

// Tangkap filter kategori jika ada
$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';

// Query data UMKM berdasarkan role dan filter
$filter_sql = "";
if (!empty($filter_kategori)) {
    $filter_sql = " AND p.kategori_usaha = '" . $conn->real_escape_string($filter_kategori) . "' ";
}

if ($loggedIn && $status == 'staff_desa') {
    $sql = "SELECT p.*, u.nama AS nama_pemilik 
            FROM pengajuan p
            JOIN users u ON p.user_id = u.id
            WHERE 1=1 $filter_sql
            ORDER BY p.tanggal_pengajuan DESC";
} elseif ($loggedIn && ($status == 'pemilik_usaha' || $status == 'user')) {
    $sql = "SELECT p.*, u.nama AS nama_pemilik 
            FROM pengajuan p
            JOIN users u ON p.user_id = u.id
            WHERE p.user_id = '$user_id' $filter_sql
            ORDER BY p.tanggal_pengajuan DESC";
} else {
    // Pengunjung publik hanya bisa melihat UMKM disetujui
    $sql = "SELECT p.*, u.nama AS nama_pemilik 
            FROM pengajuan p
            JOIN users u ON p.user_id = u.id
            WHERE LOWER(p.status) = 'disetujui' $filter_sql
            ORDER BY p.tanggal_pengajuan DESC";
}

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
<title>UMKM Desa Panjang</title>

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
    .hero {
        background: linear-gradient(135deg, #00695c, #26a69a);
        color: white;
        padding: 80px 20px;
        text-align: center;
        border-radius: 0 0 30px 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }
    .card {
        border: none;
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
    .filter-bar {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 15px;
        margin-bottom: 30px;
    }
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-shop"></i> UMKM Desa Panjang</a>
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
            </ul>

            <div>
                <?php if ($loggedIn): ?>
                    <span class="me-3 text-light">👋 Hai, <b><?=htmlspecialchars($username)?></b></span>
                    <?php if ($status == 'staff_desa'): ?>
                        <a href="dashboard.php?page=validasi" class="btn btn-outline-light btn-sm">Validasi UMKM</a>
                        <a href="dashboard.php?page=user" class="btn btn-outline-light btn-sm">Kelola User</a>
                    <?php elseif ($status == 'pemilik_usaha' || $status == 'user'): ?>
                        <a href="dashboard.php?page=ajuan" class="btn btn-light btn-sm">Ajukan UMKM</a>
                        <a href="dashboard.php?page=produk" class="btn btn-outline-light btn-sm">Kelola Produk</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-light btn-sm">Masuk</a>
                    <a href="register.php" class="btn btn-outline-light btn-sm">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <h1>🌾 Selamat Datang di UMKM Desa Panjang</h1>
        <p class="lead mt-3">Platform digital untuk menampilkan dan mengelola usaha masyarakat desa secara mudah dan transparan</p>
    </div>
</section>

<!-- Filter Kategori -->
<div class="container mt-5">
    <div class="filter-bar">
        <form method="get" class="row g-3 align-items-end">
            <!-- Dropdown Kategori -->
            <div class="col-md-4 col-sm-8">
                <label for="kategori" class="form-label fw-bold">Filter Kategori Usaha:</label>
                <select class="form-select" name="kategori" id="kategori">
                    <option value="">Semua Kategori</option>
                    <?php while ($kat = $kategoriResult->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($kat['kategori_usaha']); ?>" 
                            <?= ($filter_kategori == $kat['kategori_usaha']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($kat['kategori_usaha']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Tombol Filter -->
            <div class="col-md-2 col-sm-4 d-grid">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-filter"></i> Terapkan
                </button>
            </div>
        </form>
    </div>
</div>


<!-- Daftar UMKM -->
<section class="container my-5">
    <h2 class="mb-4 text-center text-success fw-bold">Daftar UMKM</h2>
    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($umkm = $result->fetch_assoc()): ?>
                <?php $id_pengajuan = $umkm['id_pengajuan']; ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title text-primary">
                                <i class="bi bi-shop-window"></i> <?= htmlspecialchars($umkm['nama_usaha']) ?>
                            </h5>
                            <p><b>Kategori:</b> <?= htmlspecialchars($umkm['kategori_usaha'] ?? '-') ?></p>
                            <p><b>Deskripsi:</b> <?= htmlspecialchars($umkm['deskripsi']) ?></p>
                            <p><b>Alamat:</b> <?= htmlspecialchars($umkm['alamat_usaha']) ?></p>
                            <p><b>Pemilik:</b> <?= htmlspecialchars($umkm['nama_pemilik'] ?? '-') ?></p>
                            <p><b>Tanggal Pengajuan:</b> <?= htmlspecialchars($umkm['tanggal_pengajuan']) ?></p>
                            <p><b>Tahun Berdiri:</b> <?= htmlspecialchars($umkm['tahun_berdiri'] ?? '-') ?></p>
                            <p><b>Status:</b>
                                <span class="badge 
                                    <?php 
                                        if (strtolower($umkm['status'])=='disetujui') echo 'bg-success';
                                        elseif (strtolower($umkm['status'])=='menunggu') echo 'bg-warning text-dark';
                                        else echo 'bg-danger';
                                    ?>">
                                    <?= htmlspecialchars($umkm['status']) ?>
                                </span>
                            </p>

                            <!-- Produk terkait -->
                            <?php
                            $produkQuery = $conn->query("
                                SELECT p.*, j.nama_jenis 
                                FROM produk p 
                                LEFT JOIN jenis_produk j ON p.id_jenis = j.id_jenis 
                                WHERE p.id_pengajuan='$id_pengajuan'
                            ");
                            if ($produkQuery && $produkQuery->num_rows > 0):
                            ?>
                                <hr>
                                <h6 class="text-muted"><i class="bi bi-box-seam"></i> Produk dari UMKM ini:</h6>
                                <?php while ($p = $produkQuery->fetch_assoc()): ?>
                                    <div class="produk-box">
                                        <?php if (!empty($p['foto'])): ?>
                                            <img src="uploads/<?= htmlspecialchars($p['foto']); ?>" 
                                                 class="img-fluid mb-2 rounded" 
                                                 style="height:120px; object-fit:cover; width:100%;" 
                                                 alt="<?= htmlspecialchars($p['nama_produk']); ?>">
                                        <?php endif; ?>
                                        <b><?= htmlspecialchars($p['nama_produk']); ?></b><br>
                                        <small><?= htmlspecialchars($p['deskripsi']); ?></small><br>
                                        <span class="badge bg-secondary mt-1"><?= htmlspecialchars($p['nama_jenis'] ?? 'Tanpa Jenis'); ?></span><br>
                                        <span class="text-success fw-bold">Rp<?= number_format($p['harga'], 0, ',', '.'); ?></span>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p class="text-muted"><i>Tidak ada produk yang ditambahkan.</i></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">Belum ada data UMKM untuk kategori ini.</p>
        <?php endif; ?>
    </div>
</section>

<footer>
    <p>© 2025 UMKM Desa Panjang | Sistem Informasi Pemberdayaan Masyarakat</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
