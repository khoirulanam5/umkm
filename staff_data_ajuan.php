<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Pastikan staff sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'staff_desa') {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit;
}

// === Aksi SETUJUI / TOLAK ===
if (isset($_GET['aksi']) && in_array($_GET['aksi'], ['setujui', 'tolak'])) {
    $id = $_GET['id']; // jangan intval(), karena id seperti 'PNG001' bukan angka
    $aksi = $_GET['aksi'];
    $status = ($aksi == 'setujui') ? 'disetujui' : 'ditolak';

    // gunakan prepared statement (lebih aman)
    $stmt = $conn->prepare("UPDATE pengajuan SET status=? WHERE id_pengajuan=?");
    $stmt->bind_param("ss", $status, $id);
    $stmt->execute();

    echo "<script>alert('Status pengajuan telah diperbarui menjadi $status'); 
          window.location='dashboard.php?page=data_ajuan';</script>";
    exit;
}


// === Pencarian ===
$cari = "";
if (isset($_GET['cari']) && !empty(trim($_GET['cari']))) {
    $cari = $conn->real_escape_string($_GET['cari']);
    $query = "
        SELECT p.*, u.nama AS nama_user 
        FROM pengajuan p 
        JOIN users u ON p.user_id = u.id 
        WHERE u.nama LIKE '%$cari%' OR p.nama_usaha LIKE '%$cari%'
        ORDER BY p.tanggal_pengajuan DESC
    ";
} else {
    $query = "
        SELECT p.*, u.nama AS nama_user 
        FROM pengajuan p 
        JOIN users u ON p.user_id = u.id 
        ORDER BY p.tanggal_pengajuan DESC
    ";
}
$result = $conn->query($query);
?>

<h3>📋 Data Pengajuan UMKM</h3>
<hr>

<!-- 🔍 Form Pencarian -->
<form method="get" class="mb-3 d-flex" style="max-width:400px;">
    <input type="hidden" name="page" value="data_ajuan">
    <input type="text" name="cari" class="form-control me-2" placeholder="Cari nama pemilik atau usaha..." value="<?= htmlspecialchars($cari); ?>">
    <button type="submit" class="btn btn-primary">Cari</button>
</form>

<?php if ($result && $result->num_rows > 0): ?>
<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>Nama Pemilik</th>
            <th>Nama Usaha</th>
            <th>Kategori Usaha</th>
            <th>Alamat</th>
            <th>Deskripsi</th>
            <th>Omzet</th>
            <th>Jumlah Karyawan</th>
            <th>Tahun Berdiri</th>
            <th>Tanggal Pengajuan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php $no=1; while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_pemilik']); ?></td>
            <td><?= htmlspecialchars($row['nama_usaha']); ?></td>
            <td><?= htmlspecialchars($row['kategori_usaha']); ?></td>
            <td><?= htmlspecialchars($row['alamat_usaha']); ?></td>
            <td><?= htmlspecialchars($row['deskripsi']); ?></td>
            <td>Rp <?= number_format($row['omzet'],0,',','.') ?></td>
            <td><?= htmlspecialchars($row['jumlah_karyawan']); ?></td>
            <td><?= htmlspecialchars($row['tahun_berdiri']); ?></td>
            <td><?= htmlspecialchars($row['tanggal_pengajuan']); ?></td>
            <td>
                <?php if($row['status']=='menunggu'): ?>
                    <span class="badge bg-warning text-dark">Menunggu</span>
                <?php elseif($row['status']=='disetujui'): ?>
                    <span class="badge bg-success">Disetujui</span>
                <?php else: ?>
                    <span class="badge bg-danger">Ditolak</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="dashboard.php?page=data_ajuan&aksi=lihat&id=<?= $row['id_pengajuan']; ?>" class="btn btn-info btn-sm">Detail</a>
                <?php if($row['status']=='menunggu'): ?>
                    <a href="dashboard.php?page=data_ajuan&aksi=setujui&id=<?= $row['id_pengajuan']; ?>" class="btn btn-success btn-sm">Setujui</a>
                    <a href="dashboard.php?page=data_ajuan&aksi=tolak&id=<?= $row['id_pengajuan']; ?>" class="btn btn-danger btn-sm">Tolak</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <div class="alert alert-info">
        <?php if (!empty($cari)): ?>
            Tidak ditemukan hasil untuk "<b><?= htmlspecialchars($cari); ?></b>".
        <?php else: ?>
            Belum ada pengajuan UMKM.
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php
// === DETAIL PENGAJUAN ===
if (isset($_GET['aksi'], $_GET['id']) && $_GET['aksi'] === 'lihat'):

    $id_pengajuan = trim($_GET['id']);

    // ===== DETAIL PENGAJUAN =====
    $stmt = $conn->prepare("
        SELECT p.*, u.nama AS nama_user
        FROM pengajuan p
        LEFT JOIN users u ON p.user_id = u.id
        WHERE p.id_pengajuan = ?
    ");
    $stmt->bind_param("s", $id_pengajuan);
    $stmt->execute();
    $q_pengajuan = $stmt->get_result();

    if ($q_pengajuan->num_rows > 0):
        $data = $q_pengajuan->fetch_assoc();
?>
<hr>
<h4>🧾 Detail Pengajuan</h4>
<table class="table table-bordered">
    <tr><th>Nama Pemilik</th><td><?= htmlspecialchars($data['nama_pemilik']); ?></td></tr>
    <tr><th>Nama Usaha</th><td><?= htmlspecialchars($data['nama_usaha']); ?></td></tr>
    <tr><th>Kategori Usaha</th><td><?= htmlspecialchars($data['kategori_usaha']); ?></td></tr>
    <tr><th>Alamat Usaha</th><td><?= htmlspecialchars($data['alamat_usaha']); ?></td></tr>
    <tr><th>Deskripsi</th><td><?= htmlspecialchars($data['deskripsi']); ?></td></tr>
    <tr><th>Lokasi</th><td><?= htmlspecialchars($data['nama_lokasi']); ?></td></tr>
    <tr><th>Status</th><td><?= htmlspecialchars($data['status']); ?></td></tr>
</table>

<h5>📦 Produk Terkait</h5>
<?php
    // ===== PRODUK =====
    $stmt_produk = $conn->prepare("SELECT * FROM produk WHERE id_pengajuan = ?");
    $stmt_produk->bind_param("s", $id_pengajuan);
    $stmt_produk->execute();
    $q_produk = $stmt_produk->get_result();

    if ($q_produk->num_rows > 0):
?>
<table class="table table-sm table-bordered">
    <thead>
        <tr><th>Nama Produk</th><th>Harga</th><th>Deskripsi</th><th>Foto</th></tr>
    </thead>
    <tbody>
    <?php while($p = $q_produk->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($p['nama_produk']); ?></td>
            <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
            <td><?= htmlspecialchars($p['deskripsi']); ?></td>
            <td>
                <?php if (!empty($p['foto'])): ?>
                    <img src="uploads/<?= htmlspecialchars($p['foto']); ?>" width="80">
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <p><i>Tidak ada produk yang diunggah.</i></p>
<?php endif; ?>

<h5>📁 Dokumen Pendukung</h5>
<?php
    // ===== DOKUMEN =====
    $stmt_dok = $conn->prepare("SELECT * FROM dokumen_umkm WHERE id_pengajuan = ?");
    $stmt_dok->bind_param("s", $id_pengajuan);
    $stmt_dok->execute();
    $q_dok = $stmt_dok->get_result();

    if ($q_dok->num_rows > 0):
?>
<table class="table table-sm table-bordered">
    <thead>
        <tr><th>Nama Dokumen</th><th>File</th><th>Tanggal Upload</th></tr>
    </thead>
    <tbody>
    <?php while($d = $q_dok->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($d['nama_dokumen']); ?></td>
            <td>
                <a href="uploads/<?= htmlspecialchars($d['file_dokumen']); ?>" target="_blank">
                    <?= htmlspecialchars($d['file_dokumen']); ?>
                </a>
            </td>
            <td><?= htmlspecialchars($d['tanggal_upload']); ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <p><i>Tidak ada dokumen yang diunggah.</i></p>
<?php endif; ?>

<?php
    else:
        echo "<div class='alert alert-danger'>Data pengajuan tidak ditemukan.</div>";
    endif;
endif;
?>
