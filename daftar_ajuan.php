<?php
session_start();
include 'config.php';

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID user dari session
$user_id = $_SESSION['user_id'];

// Ambil data pengajuan dari tabel ajuan_umkm
$sql = "
    SELECT id_umkm, nama_usaha, alamat_usaha, deskripsi, tanggal_pengajuan, status
    FROM ajuan_umkm
    WHERE user_id = '$user_id'
    ORDER BY tanggal_pengajuan DESC
";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Pengajuan UMKM Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">📋 Daftar Pengajuan UMKM Saya</h3>
        <a href="ajuan_umkm.php" class="btn btn-primary">+ Ajukan UMKM Baru</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama Usaha</th>
                        <th>Alamat Usaha</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                            <?php 
                                $statusClass = 'secondary';
                                if ($row['status'] == 'Menunggu') $statusClass = 'warning text-dark';
                                elseif ($row['status'] == 'Disetujui') $statusClass = 'success';
                                elseif ($row['status'] == 'Ditolak') $statusClass = 'danger';
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_usaha']); ?></td>
                                <td><?= htmlspecialchars($row['alamat_usaha']); ?></td>
                                <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['tanggal_pengajuan']); ?></td>
                                <td class="text-center">
                                    <span class="badge bg-<?= $statusClass; ?>">
                                        <?= htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data pengajuan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
