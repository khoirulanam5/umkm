<?php
if ($status != 'staff_desa') {
    echo "<p class='text-danger'>❌ Anda tidak memiliki akses ke halaman ini.</p>";
    return;
}

include 'generate_id.php'; // pastikan sudah ada file ini

// Hapus user
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus']; // gunakan string, bukan intval karena ID sekarang format USR001
    $conn->query("DELETE FROM users WHERE id='$id'");
    echo "<script>alert('✅ User berhasil dihapus'); window.location='dashboard.php?page=user';</script>";
    exit;
}

// Edit user
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM users WHERE id='$id'");
    $edit_data = $res->fetch_assoc();
}

// Simpan / update user
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_edit     = $_POST['id_edit'] ?? '';
    $nama        = mysqli_real_escape_string($conn, $_POST['nama']);
    $username    = mysqli_real_escape_string($conn, $_POST['username']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $password    = $_POST['password'];
    $telepon     = mysqli_real_escape_string($conn, $_POST['telepon']);
    $status_user = $_POST['status'];

    if ($id_edit) {
        // Update user
        $sql = "UPDATE users SET nama='$nama', username='$username', email='$email', telepon='$telepon', status='$status_user'";
        if (!empty($password)) {
            $sql .= ", password='$password'"; // tanpa hash
        }
        $sql .= " WHERE id='$id_edit'";
        $conn->query($sql);
    } else {
        // Tambah user baru
        $id = generateId($conn, 'users', 'id', 'USR'); // generate ID unik, contoh USR001
        $conn->query("INSERT INTO users (id, nama, username, email, password, telepon, status) VALUES ('$id', '$nama', '$username', '$email', '$password', '$telepon', '$status_user')");
    }

    echo "<script>alert('✅ User berhasil disimpan'); window.location='dashboard.php?page=user';</script>";
    exit;
}

// Ambil daftar user
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">Tambah / Edit User</div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id_edit" value="<?= $edit_data['id'] ?? '' ?>">
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($edit_data['nama'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($edit_data['username'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="text" name="email" class="form-control" required value="<?= htmlspecialchars($edit_data['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>Password <?= $edit_data?' (isi jika ingin ganti)':'' ?></label>
                <input type="password" name="password" class="form-control" <?= $edit_data?'':'required' ?>>
            </div>
            <div class="mb-3">
                <label>No. HP</label>
                <input type="number" name="telepon" class="form-control" required value="<?= htmlspecialchars($edit_data['telepon'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="pemilik_usaha" <?= isset($edit_data['status'])&&$edit_data['status']=='pemilik_usaha'?'selected':'' ?>>Pemilik Usaha</option>
                    <option value="staff_desa" <?= isset($edit_data['status'])&&$edit_data['status']=='staff_desa'?'selected':'' ?>>Staff Desa</option>
                </select>
            </div>
            <button class="btn btn-success"><?= $edit_data?'💾 Update':'💾 Simpan' ?></button>
            <?php if($edit_data): ?>
                <a href="dashboard.php?page=user" class="btn btn-secondary">❌ Batal</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-dark text-white">Daftar User</div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if($users && $users->num_rows>0): $no=1; ?>
                    <?php while($row=$users->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['telepon']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td>
                                <a href="dashboard.php?page=user&edit=<?= $row['id'] ?>" class="btn btn-sm btn-primary">✏️ Edit</a>
                                <a href="dashboard.php?page=user&hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center text-muted">Belum ada user.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
