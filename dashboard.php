<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama    = $_SESSION['nama'] ?? $_SESSION['username'];
$status  = $_SESSION['status'] ?? 'user';
$page    = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - UMKM Desa Panjang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<style>
body { background:#f1f8ff; font-family:'Segoe UI', sans-serif; min-height:100vh; }
.navbar { box-shadow:0 3px 10px rgba(0,0,0,0.1); }
.container { margin-top:30px; background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
.table th { background:#eaf2ff; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container-fluid">
  <a class="navbar-brand" href="dashboard.php">UMKM Desa Panjang</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav me-auto">
      <li class="nav-item"><a class="nav-link <?=($page=='home')?'active':''?>" href="dashboard.php">Beranda</a></li>

      <?php if($status=='pemilik_usaha' || $status=='user'): ?>
        <li class="nav-item"><a class="nav-link <?=($page=='ajuan')?'active':''?>" href="dashboard.php?page=ajuan">Ajukan UMKM</a></li>
        <li class="nav-item"><a class="nav-link <?=($page=='produk')?'active':''?>" href="dashboard.php?page=produk">Kelola Produk</a></li>
        <li class="nav-item"><a class="nav-link <?=($page=='jenis_produk')?'active':''?>" href="dashboard.php?page=jenis_produk">Jenis Produk</a></li>
        <li class="nav-item"><a class="nav-link <?=($page=='dokumen')?'active':''?>" href="dashboard.php?page=dokumen">Dokumen UMKM</a></li>
        <li class="nav-item"><a class="nav-link <?=($page=='galeri')?'active':''?>" href="dashboard.php?page=galeri">Galeri</a></li>

      <?php elseif($status=='staff_desa'): ?>
        <li class="nav-item"><a class="nav-link <?=($page=='data_ajuan')?'active':''?>" href="dashboard.php?page=data_ajuan">Data Ajuan</a></li>
        <li class="nav-item"><a class="nav-link <?=($page=='data_produk')?'active':''?>" href="dashboard.php?page=data_produk">Data Produk</a></li>
        <li class="nav-item"><a class="nav-link <?=($page=='data_dokumen')?'active':''?>" href="dashboard.php?page=data_dokumen">Data Dokumen</a></li>
        <li class="nav-item"><a class="nav-link <?=($page=='galeri_staff')?'active':''?>" href="dashboard.php?page=galeri_staff">Galeri</a></li>
        <li class="nav-item"><a class="nav-link <?=($page=='user')?'active':''?>" href="dashboard.php?page=user">Kelola User</a></li>
      <?php endif; ?>
    </ul>

    <div class="text-white me-3">
      Halo, <b><?=htmlspecialchars($nama)?></b> (<?=htmlspecialchars($status)?>)
    </div>
    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</div>
</nav>

<div class="container">
<?php
switch($page){
    // ------------------- USER -------------------
    case 'home':
        echo "<h3>Selamat datang di Dashboard UMKM Desa Panjang 👋</h3>
              <p>Gunakan menu di atas untuk mengelola data UMKM Anda.</p>";
        break;

    case 'ajuan': include 'dashboard_ajuan_umkm.php'; break;
    case 'produk': include 'dashboard_produk.php'; break;
    case 'jenis_produk': include 'dashboard_jenis_produk.php'; break;
    case 'dokumen': include 'dashboard_dokumen.php'; break;
    case 'galeri': include 'galeri_user.php'; break;

    // ------------------- STAFF -------------------
    case 'data_ajuan':
        if($status=='staff_desa'){ include 'staff_data_ajuan.php'; }
        else { echo "<p class='text-danger'>❌ Anda tidak memiliki akses ke halaman ini.</p>"; }
        break;

    case 'data_produk':
        if($status=='staff_desa'){ include 'staff_data_produk.php'; }
        else { echo "<p class='text-danger'>❌ Anda tidak memiliki akses ke halaman ini.</p>"; }
        break;

    case 'data_dokumen':
        if($status=='staff_desa'){ include 'staff_data_dokumen.php'; }
        else { echo "<p class='text-danger'>❌ Anda tidak memiliki akses ke halaman ini.</p>"; }
        break;

    case 'galeri_staff':
        if($status=='staff_desa'){ include 'galeri_staff.php'; }
        else { echo "<p class='text-danger'>❌ Anda tidak memiliki akses ke halaman ini.</p>"; }
        break;

    case 'user':
        if($status=='staff_desa'){ include 'kelola_user.php'; }
        else { echo "<p class='text-danger'>❌ Anda tidak memiliki akses ke halaman ini.</p>"; }
        break;

    default:
        echo "<p>Halaman tidak ditemukan.</p>";
        break;
}
?>
</div>

<footer class="text-center mt-4">&copy; <?=date('Y')?> UMKM Desa Panjang. Semua hak dilindungi.</footer>

</body>
</html>
