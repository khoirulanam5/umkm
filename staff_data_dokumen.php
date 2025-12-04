<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';

// Pastikan staff login
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'staff_desa') {
    echo "<div class='alert alert-danger'>Anda tidak memiliki akses ke halaman ini.</div>";
    exit;
}

// Ambil kata kunci pencarian (jika ada)
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Query dasar
$query = "SELECT d.*, p.nama_usaha, u.nama AS nama_user
          FROM dokumen_umkm d
          JOIN pengajuan p ON d.id_pengajuan = p.id_pengajuan
          JOIN users u ON p.user_id = u.id";

// Jika ada pencarian
if (!empty($search)) {
    $search_safe = $conn->real_escape_string($search);
    $query .= " WHERE u.nama LIKE '%$search_safe%' 
                OR p.nama_usaha LIKE '%$search_safe%'
                OR d.nama_dokumen LIKE '%$search_safe%'";
}

$query .= " ORDER BY d.tanggal_upload DESC";
$result = $conn->query($query);

// Jika query gagal
if (!$result) {
    die("<div class='alert alert-danger'>Query Error: " . $conn->error . "</div>");
}
?>

<h3>📁 Data Dokumen UMKM</h3>
<hr>

<!-- Form Pencarian -->
<form method="get" action="">
    <div style="margin-bottom: 15px;">
        <input type="hidden" name="page" value="data_dokumen">
        <input type="text" name="search" placeholder="Cari nama pemilik / usaha / dokumen..." 
               value="<?php echo htmlspecialchars($search); ?>" 
               style="padding: 8px; width: 300px;">
        <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        <a href="dashboard.php?page=data_dokumen" class="btn btn-secondary btn-sm">Reset</a>
    </div>
</form>

<?php if ($result->num_rows > 0) { ?>
<table class="table table-bordered table-striped" style="width:100%;">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>Nama Pemilik</th>
            <th>Nama Usaha</th>
            <th>Nama Dokumen</th>
            <th>File</th>
            <th>Tanggal Upload</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php 
    $no = 1; 
    while ($row = $result->fetch_assoc()) { 
        $file = htmlspecialchars($row['file_dokumen']);
        $path = "uploads/" . $file;
    ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($row['nama_user']); ?></td>
            <td><?php echo htmlspecialchars($row['nama_usaha']); ?></td>
            <td><?php echo htmlspecialchars($row['nama_dokumen']); ?></td>
            <td><?php echo htmlspecialchars($file); ?></td>
            <td><?php echo htmlspecialchars($row['tanggal_upload']); ?></td>
            <td>
                <?php 
                if (file_exists($path) && !empty($file)) {
                    echo "<a href='$path' target='_blank' class='btn btn-sm btn-info'>Lihat</a> ";
                    echo "<a href='$path' download class='btn btn-sm btn-success'>Download</a>";
                } else {
                    echo "<span style='color:red;'>File tidak ditemukan</span>";
                }
                ?>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>
<?php } else { ?>
    <div class="alert alert-info">
        Tidak ada dokumen ditemukan
        <?php echo !empty($search) ? " untuk kata kunci '<b>" . htmlspecialchars($search) . "</b>'" : ""; ?>.
    </div>
<?php } ?>
