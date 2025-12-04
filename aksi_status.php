<?php
include 'config.php';

// Pastikan method POST digunakan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Amankan input
    $id_umkm = mysqli_real_escape_string($conn, $_POST['id_umkm']);
    $status  = mysqli_real_escape_string($conn, $_POST['status']);

    // Pastikan field tidak kosong
    if (!empty($id_umkm) && !empty($status)) {
        // Update status di tabel ajuan_umkm
        $query = "UPDATE ajuan_umkm SET status = '$status' WHERE id_umkm = '$id_umkm'";
        if ($conn->query($query)) {
            // Jika disetujui, sinkronkan juga ke tabel validasi_umkm (jika ada)
            $conn->query("UPDATE validasi_umkm SET validasi = '$status' WHERE no_umkm = '$id_umkm'");
            
            // Redirect ke halaman admin/dashboard dengan pesan sukses
            echo "<script>
                    alert('✅ Status berhasil diperbarui menjadi: $status');
                    window.location.href='dashboard.php?page=kelola_ajuan';
                  </script>";
            exit;
        } else {
            echo "<script>
                    alert('❌ Gagal memperbarui status: " . addslashes($conn->error) . "');
                    window.history.back();
                  </script>";
        }
    } else {
        echo "<script>
                alert('⚠️ ID UMKM atau status tidak boleh kosong!');
                window.history.back();
              </script>";
    }
} else {
    echo "<script>
            alert('Metode tidak diizinkan!');
            window.history.back();
          </script>";
}
?>
