<?php
include 'generate_id.php'; // fungsi generateId()

// Hapus jenis produk
if (isset($_GET['hapus'])) {
    $id_jenis = $_GET['hapus']; // ID sekarang string (JNS001), jadi tidak perlu intval
    if ($conn->query("DELETE FROM jenis_produk WHERE id_jenis='$id_jenis'")) {
        echo "<script>alert('✅ Jenis Produk berhasil dihapus'); window.location='dashboard.php?page=jenis_produk';</script>";
    } else {
        echo "<script>alert('❌ Gagal menghapus data: " . addslashes($conn->error) . "');</script>";
    }
    exit;
}

// Ambil data untuk edit jika ada
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_jenis = $_GET['edit'];
    $res = $conn->query("SELECT * FROM jenis_produk WHERE id_jenis='$id_jenis'");
    $edit_data = $res->fetch_assoc();
}

// Proses simpan / update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_jenis_edit = trim($_POST['id_jenis_edit'] ?? '');
    $nama_jenis = trim(mysqli_real_escape_string($conn, $_POST['nama_jenis']));

    if ($nama_jenis == '') {
        echo "<script>alert('⚠️ Nama jenis tidak boleh kosong');</script>";
    } else {
        if ($id_jenis_edit === '') {
            // ✅ INSERT BARU dengan ID otomatis
            $id_jenis_baru = generateId($conn, 'jenis_produk', 'id_jenis', 'JNS');
            $query = "INSERT INTO jenis_produk (id_jenis, nama_jenis) VALUES ('$id_jenis_baru', '$nama_jenis')";
        } else {
            // ✅ UPDATE
            $query = "UPDATE jenis_produk SET nama_jenis='$nama_jenis' WHERE id_jenis='$id_jenis_edit'";
        }

        if ($conn->query($query)) {
            echo "<script>alert('✅ Jenis Produk berhasil disimpan'); window.location='dashboard.php?page=jenis_produk';</script>";
            exit;
        } else {
            echo "<script>alert('❌ Gagal menyimpan data: " . addslashes($conn->error) . "');</script>";
        }
    }
}

// Ambil daftar jenis produk
$jenis_list = $conn->query("SELECT * FROM jenis_produk ORDER BY nama_jenis ASC");
?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">Tambah / Edit Jenis Produk</div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id_jenis_edit" value="<?= htmlspecialchars($edit_data['id_jenis'] ?? '') ?>">
            <div class="mb-3">
                <label>Nama Jenis</label>
                <input type="text" name="nama_jenis" class="form-control" required 
                       value="<?= htmlspecialchars($edit_data['nama_jenis'] ?? '') ?>">
            </div>
            <button class="btn btn-success"><?= $edit_data ? '💾 Update' : '💾 Simpan' ?></button>
            <?php if ($edit_data): ?>
                <a href="dashboard.php?page=jenis_produk" class="btn btn-secondary">❌ Batal</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-dark text-white">Daftar Jenis Produk</div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Jenis</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($jenis_list && $jenis_list->num_rows > 0): $no = 1; ?>
                    <?php while ($row = $jenis_list->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                            <td>
                                <a href="dashboard.php?page=jenis_produk&edit=<?= $row['id_jenis'] ?>" class="btn btn-sm btn-primary">✏️ Edit</a>
                                <a href="dashboard.php?page=jenis_produk&hapus=<?= $row['id_jenis'] ?>" 
                                   class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="text-center text-muted">Belum ada jenis produk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
