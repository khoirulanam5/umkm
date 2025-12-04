<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Pastikan staff login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'staff_desa') {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit;
}

// Ambil semua data produk + nama UMKM dan user
$query = "SELECT pr.*, u.nama AS nama_user, p.nama_usaha 
          FROM produk pr
          JOIN pengajuan p ON pr.id_pengajuan = p.id_pengajuan
          JOIN users u ON p.user_id = u.id
          ORDER BY pr.id_produk DESC";

$result = $conn->query($query);
if (!$result) {
    die("Query Error: " . $conn->error);
}
?>

<h3>📦 Data Produk UMKM</h3>
<hr>

<?php if ($result->num_rows > 0): ?>
<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Nama Usaha</th>
            <th>Nama Pemilik</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Foto</th>
        </tr>
    </thead>
    <tbody>
    <?php $no=1; while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_produk']); ?></td>
            <td><?= htmlspecialchars($row['nama_usaha']); ?></td>
            <td><?= htmlspecialchars($row['nama_user']); ?></td>
            <td>Rp <?= number_format($row['harga'],0,',','.'); ?></td>
            <td><?= htmlspecialchars($row['deskripsi']); ?></td>
            <td>
                <?php if (!empty($row['foto'])): ?>
                    <img src="uploads/<?= htmlspecialchars($row['foto']); ?>" width="80">
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <div class="alert alert-info">Belum ada produk UMKM.</div>
<?php endif; ?>
