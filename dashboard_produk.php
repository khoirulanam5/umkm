<?php 
if (session_status() === PHP_SESSION_NONE) session_start();
include 'config.php';
include 'generate_id.php'; // 🔹 tambahkan ini untuk fungsi generateId()

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- Hapus Produk ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus']; // gunakan string karena id_produk akan jadi varchar
    $conn->query("DELETE FROM produk 
                  WHERE id_produk='$id' 
                  AND id_pengajuan IN (SELECT id_pengajuan FROM pengajuan WHERE user_id='$user_id')");
    echo "<script>alert('🗑️ Produk berhasil dihapus!'); window.location='dashboard.php?page=produk';</script>";
    exit;
}

// --- Mode Edit ---
$editMode = false;
$data = null;
if (isset($_GET['edit'])) {
    $editMode = true;
    $id = $_GET['edit'];
    $data = $conn->query("SELECT p.* FROM produk p 
                          JOIN pengajuan pg ON p.id_pengajuan = pg.id_pengajuan 
                          WHERE p.id_produk='$id' AND pg.user_id='$user_id'")->fetch_assoc();
    if (!$data) {
        echo "<script>alert('Produk tidak ditemukan!'); window.location='dashboard.php?page=produk';</script>";
        exit;
    }
}

// --- Simpan / Update Produk ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_jenis = mysqli_real_escape_string($conn, $_POST['id_jenis']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Upload foto
    $foto = "";
    if (!empty($_FILES['foto']['name'])) {
        $foto = time() . "_" . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
    } elseif ($editMode) {
        $foto = $data['foto'];
    }

    if ($editMode) {
        // 🔁 UPDATE
        $sql = "UPDATE produk SET 
                    id_jenis='$id_jenis',
                    nama_produk='$nama', 
                    harga='$harga', 
                    deskripsi='$deskripsi', 
                    foto='$foto'
                WHERE id_produk='{$data['id_produk']}'";
        $conn->query($sql);
        echo "<script>alert('✅ Produk berhasil diperbarui!'); window.location='dashboard.php?page=produk';</script>";
    } else {
        // 🆕 TAMBAH PRODUK BARU
        $res_pg = $conn->query("SELECT id_pengajuan FROM pengajuan WHERE user_id='$user_id' ORDER BY id_pengajuan DESC LIMIT 1");
        if ($res_pg->num_rows > 0) {
            $id_pengajuan = $res_pg->fetch_assoc()['id_pengajuan'];

            // 🔹 Generate ID unik produk (PRD001, PRD002, dst)
            $id_produk = generateId($conn, 'produk', 'id_produk', 'PRD');

            $sql = "INSERT INTO produk (id_produk, id_pengajuan, id_jenis, nama_produk, harga, deskripsi, foto)
                    VALUES ('$id_produk', '$id_pengajuan', '$id_jenis', '$nama', '$harga', '$deskripsi', '$foto')";
            $conn->query($sql);
            echo "<script>alert('✅ Produk baru berhasil ditambahkan dengan ID $id_produk!'); window.location='dashboard.php?page=produk';</script>";
        } else {
            echo "<script>alert('❌ Anda harus membuat pengajuan UMKM terlebih dahulu.'); window.location='dashboard.php?page=ajuan';</script>";
        }
    }
    exit;
}

// --- Ambil Semua Produk User ---
$produk = $conn->query("SELECT p.*, pg.user_id, j.nama_jenis FROM produk p 
                        JOIN pengajuan pg ON p.id_pengajuan = pg.id_pengajuan 
                        LEFT JOIN jenis_produk j ON p.id_jenis=j.id_jenis
                        WHERE pg.user_id='$user_id' 
                        ORDER BY p.id_produk DESC");

// --- Ambil Semua Jenis Produk ---
$jenis_produk_all = $conn->query("SELECT * FROM jenis_produk ORDER BY nama_jenis ASC");
?>

<div class="container mt-4 mb-5">
    <h3 class="text-center mb-4 text-primary fw-bold">📦 Kelola Produk UMKM Anda</h3>

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white fw-bold"><?= $editMode ? '✏️ Edit Produk' : '➕ Tambah Produk Baru' ?></div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <!-- Pilih Jenis Produk -->
                <div class="mb-3">
                    <label class="form-label">Jenis Produk</label>
                    <select id="id_jenis" name="id_jenis" class="form-select" required>
                        <option value="">-- Pilih Jenis Produk --</option>
                        <?php while($row = $jenis_produk_all->fetch_assoc()): ?>
                            <option value="<?= $row['id_jenis'] ?>" <?= $editMode && $row['id_jenis']==$data['id_jenis']?'selected':'' ?>>
                                <?= htmlspecialchars($row['nama_jenis']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required value="<?= $editMode ? htmlspecialchars($data['nama_produk']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" required value="<?= $editMode ? htmlspecialchars($data['harga']) : '' ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required><?= $editMode ? htmlspecialchars($data['deskripsi']) : '' ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk</label>
                    <input type="file" name="foto" class="form-control">
                    <?php if ($editMode && !empty($data['foto'])): ?>
                        <img src="uploads/<?= htmlspecialchars($data['foto']) ?>" width="120" class="mt-2 rounded">
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-success"><?= $editMode ? '💾 Simpan Perubahan' : '📤 Tambah Produk' ?></button>
                <?php if ($editMode): ?><a href="dashboard.php?page=produk" class="btn btn-secondary">Batal</a><?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Daftar Produk -->
    <div class="card shadow">
        <div class="card-header bg-dark text-white fw-bold">📋 Daftar Produk Anda</div>
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($produk->num_rows>0): $no=1; while($row=$produk->fetch_assoc()): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center">
                                <?php if($row['foto']): ?>
                                    <img src="uploads/<?= $row['foto'] ?>" width="80" class="rounded">
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                            <td><?= htmlspecialchars($row['nama_jenis'] ?? '-') ?></td>
                            <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
                            <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                            <td class="text-center">
                                <a href="dashboard.php?page=produk&edit=<?= $row['id_produk'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="dashboard.php?page=produk&hapus=<?= $row['id_produk'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada produk yang ditambahkan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
