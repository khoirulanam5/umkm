<?php
include 'config.php';
include 'generate_id.php'; // 🔹 panggil di sini

// Pastikan session sudah ada
// $user_id sudah tersedia dari dashboard.php

// --- Ambil daftar pengajuan user ---
$pengajuan = $conn->query("SELECT * FROM pengajuan WHERE user_id='$user_id' ORDER BY tanggal_pengajuan DESC");

// --- Hapus Dokumen ---
if(isset($_GET['hapus_dokumen'])){
    $id_dokumen = $_GET['hapus_dokumen'];
    $fileQuery = $conn->prepare("SELECT file_dokumen FROM dokumen_umkm WHERE id_dokumen=?");
    $fileQuery->bind_param("s", $id_dokumen);
    $fileQuery->execute();
    $fileResult = $fileQuery->get_result();
    if($fileResult->num_rows>0){
        $fileRow = $fileResult->fetch_assoc();
        $file_path = 'uploads/'.$fileRow['file_dokumen'];
        if(file_exists($file_path)) unlink($file_path);
        $conn->query("DELETE FROM dokumen_umkm WHERE id_dokumen='$id_dokumen'");
        echo "<script>alert('✅ Dokumen berhasil dihapus'); window.location='dashboard.php?page=dokumen';</script>";
        exit;
    }
}

// --- Upload Dokumen ---
if(isset($_POST['upload_dokumen'])){
    $id_pengajuan = $_POST['id_pengajuan'];
    $nama_dokumen = $_POST['nama_dokumen'];
    $total_files = count($_FILES['file_dokumen']['name']);
    $allowed = ['pdf','jpg','jpeg','png','gif'];
    $success_count = 0;

    for($i=0; $i<$total_files; $i++){
        $file_name = $_FILES['file_dokumen']['name'][$i];
        $file_tmp  = $_FILES['file_dokumen']['tmp_name'][$i];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if(in_array($ext, $allowed)){
            $id_dokumen = generateId($conn, 'dokumen_umkm', 'id_dokumen', 'DKM'); // 🔹 panggil fungsi di sini
            $new_name = time().'_'.$i.'_'.$file_name;

            if(move_uploaded_file($file_tmp, 'uploads/'.$new_name)){
                $doc_name = htmlspecialchars($nama_dokumen[$i] ?? pathinfo($file_name, PATHINFO_FILENAME));
                $tanggal_upload = date('Y-m-d');
                $conn->query("INSERT INTO dokumen_umkm (id_dokumen, id_pengajuan, nama_dokumen, file_dokumen, tanggal_upload)
                              VALUES ('$id_dokumen','$id_pengajuan','$doc_name','$new_name','$tanggal_upload')");
                $success_count++;
            }
        }
    }

    if($success_count > 0){
        echo "<script>alert('✅ $success_count dokumen berhasil diupload'); window.location='dashboard.php?page=dokumen';</script>";
        exit;
    } else {
        echo "<div class='text-danger'>❌ Tidak ada file berhasil diupload atau format tidak diperbolehkan.</div>";
    }
}

// --- Ambil semua dokumen user ---
$dokumen = $conn->query("SELECT d.*, p.nama_usaha FROM dokumen_umkm d 
                         JOIN pengajuan p ON d.id_pengajuan=p.id_pengajuan
                         WHERE p.user_id='$user_id' ORDER BY d.tanggal_upload DESC");
?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">📂 Upload Dokumen UMKM</div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Pilih Pengajuan</label>
                <select name="id_pengajuan" class="form-control" required>
                    <option value="">-- Pilih Usaha --</option>
                    <?php while($p=$pengajuan->fetch_assoc()): ?>
                        <option value="<?= $p['id_pengajuan'] ?>"><?= htmlspecialchars($p['nama_usaha']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Nama Dokumen</label>
                <input type="text" name="nama_dokumen[]" class="form-control" placeholder="Nama dokumen" required>
            </div>
            <div class="mb-3">
                <label>Pilih File</label>
                <input type="file" name="file_dokumen[]" class="form-control" multiple required>
            </div>
            <button class="btn btn-success" name="upload_dokumen">💾 Upload</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-dark text-white">📋 Daftar Dokumen</div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th><th>Usaha</th><th>Nama Dokumen</th><th>File</th><th>Tanggal</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if($dokumen && $dokumen->num_rows>0): $no=1; ?>
                    <?php while($row=$dokumen->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_usaha']) ?></td>
                            <td><?= htmlspecialchars($row['nama_dokumen']) ?></td>
                            <td><a href="uploads/<?= $row['file_dokumen'] ?>" target="_blank">📄 Lihat</a></td>
                            <td><?= $row['tanggal_upload'] ?></td>
                            <td>
                                <a href="dashboard.php?page=dokumen&hapus_dokumen=<?= $row['id_dokumen'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus dokumen?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted">Belum ada dokumen.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
