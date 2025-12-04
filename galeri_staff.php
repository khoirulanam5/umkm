<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include 'config.php';

// Cek hak akses staff
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'staff_desa') {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit;
}

// Filter user jika dipilih
$filter_user = $_GET['user'] ?? '';
$users = $conn->query("SELECT id, nama FROM users WHERE status IN ('user','pemilik_usaha') ORDER BY nama ASC");

// Query data pengajuan
$where = $filter_user ? "WHERE p.user_id='$filter_user'" : "";
$pengajuan = $conn->query("
    SELECT p.*, u.nama AS nama_user
    FROM pengajuan p
    JOIN users u ON p.user_id = u.id
    $where
    ORDER BY p.id_pengajuan DESC
");
?>

<h3 class="text-primary mb-4">🖼️ Galeri UMKM - Staff Desa</h3>

<form method="GET" class="mb-3">
  <input type="hidden" name="page" value="galeri_staff">
  <div class="row">
    <div class="col-md-6">
      <select name="user" class="form-select" onchange="this.form.submit()">
        <option value="">-- Semua User --</option>
        <?php while($u = $users->fetch_assoc()): ?>
          <option value="<?= $u['id'] ?>" <?= ($filter_user==$u['id'])?'selected':'' ?>>
            <?= htmlspecialchars($u['nama']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>
  </div>
</form>

<?php if ($pengajuan && $pengajuan->num_rows > 0): ?>
  <?php while($pg = $pengajuan->fetch_assoc()): ?>
    <div class="card mb-4 shadow">
      <div class="card-header bg-success text-white fw-bold">
        📄 <?= htmlspecialchars($pg['nama_usaha']) ?>
        <span class="float-end"><?= htmlspecialchars($pg['nama_user']) ?></span>
      </div>
      <div class="card-body">
        <p><b>Alamat:</b> <?= htmlspecialchars($pg['alamat_usaha']) ?></p>
        <p><b>Status Pengajuan:</b> 
          <?php 
            if ($pg['status'] == 'disetujui') echo "<span class='badge bg-success'>Disetujui</span>";
            elseif ($pg['status'] == 'ditolak') echo "<span class='badge bg-danger'>Ditolak</span>";
            else echo "<span class='badge bg-warning text-dark'>Menunggu</span>";
          ?>
        </p>

        <!-- Produk -->
        <?php
        $produk = $conn->query("
          SELECT p.*, j.nama_jenis 
          FROM produk p 
          LEFT JOIN jenis_produk j ON p.id_jenis = j.id_jenis 
          WHERE p.id_pengajuan = '{$pg['id_pengajuan']}'
        ");
        ?>
        <h6 class="mt-3 text-primary">📦 Produk:</h6>
        <div class="row">
        <?php if ($produk && $produk->num_rows > 0): ?>
          <?php while($p = $produk->fetch_assoc()): ?>
            <div class="col-md-3 mb-3">
              <div class="card shadow-sm">
                <?php if(!empty($p['foto'])): ?>
                  <img src="uploads/<?= htmlspecialchars($p['foto']) ?>" class="card-img-top" style="height:150px;object-fit:cover;">
                <?php else: ?>
                  <div class="p-3 text-muted text-center">Tidak ada foto</div>
                <?php endif; ?>
                <div class="card-body p-2">
                  <h6><?= htmlspecialchars($p['nama_produk']) ?></h6>
                  <p class="small text-muted mb-1"><?= htmlspecialchars($p['nama_jenis'] ?? '-') ?></p>
                  <p class="small">Rp <?= number_format($p['harga'] ?? 0,0,',','.') ?></p>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="text-muted">Tidak ada produk.</p>
        <?php endif; ?>
        </div>

        <!-- Dokumen -->
        <?php
        $dokumen = $conn->query("SELECT * FROM dokumen_umkm WHERE id_pengajuan='{$pg['id_pengajuan']}'");
        ?>
        <h6 class="mt-3 text-dark">📁 Dokumen:</h6>
        <?php if ($dokumen && $dokumen->num_rows > 0): ?>
          <ul>
          <?php while($d = $dokumen->fetch_assoc()): ?>
            <li>
              <?= htmlspecialchars($d['nama_dokumen']) ?> 
              (<a href="uploads/<?= htmlspecialchars($d['file_dokumen']) ?>" target="_blank">Lihat</a>)
            </li>
          <?php endwhile; ?>
          </ul>
        <?php else: ?>
          <p class="text-muted">Belum ada dokumen.</p>
        <?php endif; ?>

        <!-- Galeri -->
        <?php
        $galeri = $conn->query("SELECT * FROM galeri WHERE id_pengajuan='{$pg['id_pengajuan']}' ORDER BY tanggal_upload DESC");
        ?>
        <h6 class="mt-3 text-info">🖼️ Galeri Kegiatan:</h6>
        <div class="row">
        <?php if ($galeri && $galeri->num_rows > 0): ?>
          <?php while($g = $galeri->fetch_assoc()): ?>
            <div class="col-md-3 mb-3">
              <div class="card shadow-sm">
                <?php if(!empty($g['file_media'])): ?>
                  <img src="uploads/<?= htmlspecialchars($g['file_media']) ?>" class="card-img-top" style="height:150px;object-fit:cover;">
                <?php endif; ?>
                <div class="card-body p-2">
                  <h6><?= htmlspecialchars($g['judul']) ?></h6>
                  <p class="small text-muted"><?= htmlspecialchars($g['tanggal_upload']) ?></p>
                  <p class="small"><?= htmlspecialchars($g['deskripsi'] ?? '-') ?></p>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="text-muted">Belum ada galeri.</p>
        <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <div class="alert alert-info">Belum ada data UMKM ditemukan.</div>
<?php endif; ?>
