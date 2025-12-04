<?php
session_start();
include 'config.php';

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil daftar UMKM yang sudah divalidasi (Disetujui atau Ditolak)
$sql = "
    SELECT nama_usaha, alamat_usaha, deskripsi, tanggal_pengajuan, status
    FROM ajuan_umkm
    WHERE user_id = '$user_id' 
    AND status IN ('Disetujui', 'Ditolak')
    ORDER BY tanggal_pengajuan DESC
";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Validasi UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">📑 Daftar Validasi UMKM Saya</h3>
        <a href="daftar_ajuan.php" class="btn btn-secondary">⬅ Kembali ke Daftar Ajuan</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama Usaha</th>
                        <th>Alamat Usaha</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status Validasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result && $result->num_rows > 0): 
                        $no = 1;
                        while ($row = $result->fetch_assoc()):
                            $statusClass = ($row['status'] == 'Disetujui') ? 'success' : 'danger';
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
                    <?php 
                        endwhile;
                    else: 
                    ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada data validasi UMKM.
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
