<?php
session_start();
include 'config.php';

// Cek apakah admin login
if (!isset($_SESSION['ses_username']) || $_SESSION['ses_status'] != 'admin') {
    echo "<meta http-equiv='refresh' content='0;url=login.php'>";
    exit;
}

// Proses ubah status UMKM
if (isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE ajuan_umkm SET status = ? WHERE id_umkm = ?");
    $stmt->bind_param("si", $status, $id);
    if ($stmt->execute()) {
        $alert = "✅ Status berhasil diperbarui!";
    } else {
        $alert = "❌ Gagal memperbarui status: " . $conn->error;
    }
}

// Ambil semua data UMKM beserta user-nya
$sql = "SELECT ajuan_umkm.*, user.nama 
        FROM ajuan_umkm
        JOIN user ON ajuan_umkm.user_id = user.id
        ORDER BY ajuan_umkm.tanggal_pengajuan DESC";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kelola UMKM - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #f0f6fa;
    font-family: 'Poppins', sans-serif;
}
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.card-header {
    background: linear-gradient(90deg, #0077b6, #00b4d8);
    color: white;
    font-weight: 600;
}
.table th {
    background-color: #f8f9fa;
}
.btn-primary {
    background-color: #00b4d8;
    border: none;
}
.btn-primary:hover {
    background-color: #0096c7;
}
.badge-menunggu { background-color: #f1c40f; color: #000; }
.badge-diterima { background-color: #2ecc71; }
.badge-ditolak { background-color: #e74c3c; }
</style>
</head>
<body>
<div class="container mt-5 mb-5">

    <div class="card">
        <div class="card-header text-center">
            <h3>📋 Kelola UMKM (Admin)</h3>
        </div>
        <div class="card-body">

            <?php if (!empty($alert)): ?>
                <div class="alert alert-info text-center"><?= $alert; ?></div>
            <?php endif; ?>

            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>Nama Pemilik</th>
                        <th>Nama Usaha</th>
                        <th>Alamat</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['nama_usaha']); ?></td>
                                <td><?= htmlspecialchars($row['alamat_usaha']); ?></td>
                                <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                                <td><?= htmlspecialchars($row['tanggal_pengajuan']); ?></td>
                                <td>
                                    <?php if ($row['status'] == 'Menunggu'): ?>
                                        <span class="badge badge-menunggu">Menunggu</span>
                                    <?php elseif ($row['status'] == 'Diterima'): ?>
                                        <span class="badge badge-diterima">Diterima</span>
                                    <?php else: ?>
                                        <span class="badge badge-ditolak">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="post" class="d-flex">
                                        <input type="hidden" name="id" value="<?= $row['id_umkm']; ?>">
                                        <select name="status" class="form-select form-select-sm me-2" required>
                                            <option value="Menunggu" <?= $row['status']=='Menunggu'?'selected':''; ?>>Menunggu</option>
                                            <option value="Diterima" <?= $row['status']=='Diterima'?'selected':''; ?>>Setujui</option>
                                            <option value="Ditolak" <?= $row['status']=='Ditolak'?'selected':''; ?>>Tolak</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                    <a href="detail_umkm.php?id=<?= $row['id_umkm']; ?>" class="btn btn-sm btn-info mt-2">Detail</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center">Belum ada pengajuan UMKM.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>
</body>
</html>
