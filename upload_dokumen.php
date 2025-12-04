<?php
session_start();
include 'config.php';

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['id'];

// Cek apakah form di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_pengajuan = intval($_POST['id_pengajuan']);
    $nama_dokumen_arr = $_POST['nama_dokumen'] ?? [];
    $files = $_FILES['file_dokumen'] ?? null;

    if (!$id_pengajuan || !$files) {
        echo "<script>alert('❌ Terjadi kesalahan, data tidak lengkap!'); window.history.back();</script>";
        exit;
    }

    $allowed_ext = ['pdf','jpg','jpeg','png','gif'];
    $upload_dir = 'uploads/';

    foreach ($files['name'] as $index => $filename) {
        $tmp_name = $files['tmp_name'][$index];
        $error = $files['error'][$index];
        $size = $files['size'][$index];
        $doc_name = trim($nama_dokumen_arr[$index] ?? '');

        if ($error === UPLOAD_ERR_OK && $filename && $doc_name) {
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_ext)) {
                echo "<script>alert('❌ File $filename tidak diperbolehkan. Hanya PDF/JPG/PNG/GIF.'); window.history.back();</script>";
                exit;
            }

            $new_name = time().'_'.rand(1000,9999).'_'.preg_replace("/[^a-zA-Z0-9_\-\.]/", "", $filename);
            $destination = $upload_dir . $new_name;

            if (move_uploaded_file($tmp_name, $destination)) {
                $tanggal_upload = date('Y-m-d H:i:s');

                // Simpan ke database
                $stmt = $conn->prepare("INSERT INTO dokumen_umkm (id_pengajuan, nama_dokumen, file_dokumen, tanggal_upload) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isss", $id_pengajuan, $doc_name, $new_name, $tanggal_upload);
                $stmt->execute();
                $stmt->close();
            } else {
                echo "<script>alert('❌ Gagal mengunggah file $filename.'); window.history.back();</script>";
                exit;
            }
        }
    }

    echo "<script>alert('✅ Dokumen berhasil diupload!'); window.location='dashboard.php?page=dokumen';</script>";
    exit;
}

echo "<script>alert('❌ Tidak ada data yang dikirim.'); window.history.back();</script>";
exit;
?>
