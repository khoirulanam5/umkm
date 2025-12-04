<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil dokumen user
$query = "SELECT d.id_dokumen, d.nama_dokumen, d.file_dokumen, d.tanggal_upload
          FROM dokumen_umkm d
          INNER JOIN pengajuan p ON d.id_pengajuan = p.id_pengajuan
          WHERE p.user_id = ?
          ORDER BY d.tanggal_upload DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumen UMKM Saya</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        /* Modal Style */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background: rgba(0,0,0,0.6); }
        .modal-content { background-color: #fff; margin: 5% auto; padding: 20px; border-radius: 8px; width: 80%; max-width: 900px; position: relative; }
        .close { position: absolute; top: 10px; right: 20px; font-size: 28px; font-weight: bold; cursor: pointer; }
        iframe { width: 100%; height: 500px; border: none; }
        img { max-width: 100%; height: auto; display: block; margin: 0 auto; }
    </style>
</head>
<body>
    <h2>Dokumen UMKM Saya</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dokumen</th>
                <th>Tanggal Upload</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if($result->num_rows > 0){
                $no = 1;
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['nama_dokumen']."</td>
                        <td>".$row['tanggal_upload']."</td>
                        <td>
                            <a href='uploads/".$row['file_dokumen']."' target='_blank'>Lihat Baru</a> |
                            <a href='download.php?id=".$row['id_dokumen']."'>Download</a> |
                            <a href='#' onclick='openModal(\"uploads/".$row['file_dokumen']."\")'>Preview</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Tidak ada dokumen.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Modal Popup -->
    <div id="previewModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div id="previewContainer"></div>
        </div>
    </div>

    <script>
        function openModal(file) {
            const modal = document.getElementById('previewModal');
            const container = document.getElementById('previewContainer');
            const ext = file.split('.').pop().toLowerCase();

            if(ext === 'pdf'){
                container.innerHTML = '<iframe src="'+file+'"></iframe>';
            } else if(['jpg','jpeg','png','gif'].includes(ext)){
                container.innerHTML = '<img src="'+file+'">';
            } else {
                container.innerHTML = '<p>Preview hanya tersedia untuk PDF dan gambar.</p>';
            }

            modal.style.display = "block";
        }

        function closeModal() {
            const modal = document.getElementById('previewModal');
            const container = document.getElementById('previewContainer');
            container.innerHTML = ''; // bersihkan konten
            modal.style.display = "none";
        }

        // Tutup modal saat klik di luar konten
        window.onclick = function(event) {
            const modal = document.getElementById('previewModal');
            if(event.target == modal){
                closeModal();
            }
        }
    </script>
</body>
</html>
