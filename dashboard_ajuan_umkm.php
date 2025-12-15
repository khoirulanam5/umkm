<?php
include 'generate_id.php'; // untuk fungsi generateId()

// Pastikan session sudah aktif di dashboard.php
$edit_data = null;

// --- Edit ---
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit']; // gunakan string karena id_pengajuan bukan integer
    $res = $conn->query("SELECT * FROM pengajuan WHERE id_pengajuan='$id_edit' AND user_id='$user_id'");
    $edit_data = $res->fetch_assoc();
}

// --- Simpan / Update ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_edit = $_POST['id_edit'] ?? '';
    $nama_pemilik   = mysqli_real_escape_string($conn, $_POST['nama_pemilik']);
    $nama_usaha     = mysqli_real_escape_string($conn, $_POST['nama_usaha']);
    $alamat         = mysqli_real_escape_string($conn, $_POST['alamat_usaha']);
    $deskripsi      = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $nama_lokasi    = mysqli_real_escape_string($conn, $_POST['nama_lokasi']);
    $latitude       = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude      = mysqli_real_escape_string($conn, $_POST['longitude']);
    $omzet          = mysqli_real_escape_string($conn, $_POST['omzet']);
    $jumlah_karyawan= mysqli_real_escape_string($conn, $_POST['jumlah_karyawan']);
    $tahun_berdiri  = mysqli_real_escape_string($conn, $_POST['tahun_berdiri']);
    $tanggal        = mysqli_real_escape_string($conn, $_POST['tanggal_pengajuan']);
    $status         = 'menunggu';
    $kategori_usaha = mysqli_real_escape_string($conn, $_POST['kategori_usaha']);

    if ($id_edit) {
        // 🔁 UPDATE DATA
        $sql = "UPDATE pengajuan SET 
                    nama_pemilik='$nama_pemilik',
                    nama_usaha='$nama_usaha',
                    alamat_usaha='$alamat',
                    deskripsi='$deskripsi',
                    nama_lokasi='$nama_lokasi',
                    latitude='$latitude',
                    longitude='$longitude',
                    omzet='$omzet',
                    jumlah_karyawan='$jumlah_karyawan',
                    tahun_berdiri='$tahun_berdiri',
                    tanggal_pengajuan='$tanggal',
                    kategori_usaha='$kategori_usaha'
                WHERE id_pengajuan='$id_edit' AND user_id='$user_id'";
    } else {
        // 🆕 INSERT BARU
        $id_pengajuan = generateId($conn, 'pengajuan', 'id_pengajuan', 'PNG');
        $sql = "INSERT INTO pengajuan 
                (id_pengajuan, user_id, nama_pemilik, nama_usaha, alamat_usaha, deskripsi, nama_lokasi, latitude, longitude, omzet, jumlah_karyawan, tahun_berdiri, tanggal_pengajuan, status, kategori_usaha)
                VALUES 
                ('$id_pengajuan', '$user_id', '$nama_pemilik', '$nama_usaha', '$alamat', '$deskripsi', '$nama_lokasi', '$latitude', '$longitude', '$omzet', '$jumlah_karyawan', '$tahun_bardiri', '$tanggal', '$status', '$kategori_usaha')";
    }

    if ($conn->query($sql)) {
        echo "<script>alert('✅ Pengajuan berhasil disimpan!'); window.location='dashboard.php?page=ajuan';</script>";
        exit;
    } else {
        echo "<div class='text-danger'>❌ Terjadi kesalahan: " . $conn->error . "</div>";
    }
}

// --- Hapus ---
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $conn->query("DELETE FROM pengajuan WHERE id_pengajuan='$id_hapus' AND user_id='$user_id'");
    echo "<script>alert('✅ Pengajuan berhasil dihapus'); window.location='dashboard.php?page=ajuan';</script>";
    exit;
}

// --- Ambil daftar pengajuan ---
$ajuan = $conn->query("SELECT * FROM pengajuan WHERE user_id='$user_id' ORDER BY tanggal_pengajuan DESC");
?>


<!-- Formulir -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">Formulir Pengajuan Usaha</div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="id_edit" value="<?= $edit_data['id_pengajuan'] ?? '' ?>">
            <input type="hidden" name="latitude" id="latitude" value="<?= $edit_data['latitude'] ?? '' ?>">
            <input type="hidden" name="longitude" id="longitude" value="<?= $edit_data['longitude'] ?? '' ?>">

            <div class="mb-3">
                <label>Nama Pemilik</label>
                <input type="text" name="nama_pemilik" class="form-control" required value="<?= htmlspecialchars($edit_data['nama_pemilik'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>Nama Usaha</label>
                <input type="text" name="nama_usaha" class="form-control" required value="<?= htmlspecialchars($edit_data['nama_usaha'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>Alamat Usaha</label>
                <textarea name="alamat_usaha" class="form-control" rows="3" required><?= htmlspecialchars($edit_data['alamat_usaha'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label>Nama Lokasi</label>
                <input type="text" name="nama_lokasi" id="nama_lokasi" class="form-control" placeholder="Ketik nama tempat..." value="<?= htmlspecialchars($edit_data['nama_lokasi'] ?? '') ?>">
                <ul id="results" class="list-group position-absolute"></ul>
                <div id="map" style="height:300px; margin-top:10px;"></div>
            </div>

            <div class="mb-3">
                <label>Omzet</label>
                <input type="number" name="omzet" class="form-control" required value="<?= htmlspecialchars($edit_data['omzet'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>Jumlah Karyawan</label>
                <input type="text" name="jumlah_karyawan" class="form-control" required value="<?= htmlspecialchars($edit_data['jumlah_karyawan'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>Tahun Berdiri</label>
                <input type="text" name="tahun_berdiri" class="form-control" required value="<?= htmlspecialchars($edit_data['tahun_berdiri'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label>Deskripsi Usaha</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($edit_data['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label>Tanggal Pengajuan</label>
                <input type="date" name="tanggal_pengajuan" class="form-control" required value="<?= $edit_data['tanggal_pengajuan'] ?? date('Y-m-d') ?>">
            </div>

            <div class="mb-3">
                <label>Kategori Usaha</label>
                <input type="text" name="kategori_usaha" class="form-control" required value="<?= htmlspecialchars($edit_data['kategori_usaha'] ?? '') ?>">
            </div>

            <button class="btn btn-success"><?= $edit_data ? '💾 Update' : '💾 Simpan' ?></button>
            <?php if($edit_data): ?>
                <a href="dashboard.php?page=ajuan" class="btn btn-secondary">❌ Batal</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Tabel Daftar -->
<div class="card">
    <div class="card-header bg-dark text-white">📋 Daftar Pengajuan</div>
    <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemilik</th>
                    <th>Usaha</th>
                    <th>Alamat</th>
                    <th>Lokasi</th>
                    <th>Omzet</th>
                    <th>Jumlah Karyawan</th>
                    <th>Tahun Berdiri</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Kategori Usaha</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if($ajuan && $ajuan->num_rows>0): $no=1; ?>
                <?php while($row=$ajuan->fetch_assoc()): 
                    $warna = ($row['status']=='disetujui')?'success':(($row['status']=='ditolak')?'danger':'warning');
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_pemilik']) ?></td>
                    <td><?= htmlspecialchars($row['nama_usaha']) ?></td>
                    <td><?= htmlspecialchars($row['alamat_usaha']) ?></td>
                    <td>
                        <?php if($row['latitude'] && $row['longitude']): ?>
                            <a href="https://www.google.com/maps?q=<?= $row['latitude'] ?>,<?= $row['longitude'] ?>" target="_blank">🌍 Lihat</a>
                        <?php else: ?>
                            <span class="text-muted">Belum diisi</span>
                        <?php endif; ?>
                    </td>
                    <td>Rp <?= number_format($row['omzet'],0,',','.') ?></td>
                    <td><?= htmlspecialchars($row['jumlah_karyawan']) ?></td>
                    <td><?= htmlspecialchars($row['tahun_berdiri']) ?></td>
                    <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                    <td><?= $row['tanggal_pengajuan'] ?></td>
                    <td><span class="badge bg-<?= $warna ?>"><?= ucfirst($row['status']) ?></span></td>
                    <td><?= htmlspecialchars($row['kategori_usaha']) ?></td>
                    <td>
                        <a href="dashboard.php?page=ajuan&edit=<?= $row['id_pengajuan'] ?>" class="btn btn-sm btn-primary">✏️ Edit</a>
                        <a href="dashboard.php?page=ajuan&hapus=<?= $row['id_pengajuan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">🗑️ Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center text-muted">Belum ada pengajuan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
const input = document.getElementById('nama_lokasi');
const results = document.getElementById('results');

let lat = <?= $edit_data['latitude'] ?? -6.816 ?>;
let lng = <?= $edit_data['longitude'] ?? 110.834 ?>;

const map = L.map('map').setView([lat,lng],13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'&copy; OSM'}).addTo(map);

const marker = L.marker([lat,lng],{draggable:true}).addTo(map);
marker.on('dragend', function(){
    let pos = marker.getLatLng();
    document.getElementById('latitude').value = pos.lat.toFixed(8);
    document.getElementById('longitude').value = pos.lng.toFixed(8);
});

input.addEventListener('input', function(){
    let q = input.value.trim();
    if(q.length<3){ results.innerHTML=''; return; }
    fetch('autocomplete.php?q='+encodeURIComponent(q))
    .then(res=>res.json())
    .then(data=>{
        results.innerHTML='';
        data.forEach(item=>{
            let li = document.createElement('li');
            li.textContent = item.display_name;
            li.onclick = function(){
                input.value = item.display_name;
                let lat = parseFloat(item.lat);
                let lon = parseFloat(item.lon);
                marker.setLatLng([lat,lon]);
                map.setView([lat,lon],16);
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lon;
                results.innerHTML='';
            };
            results.appendChild(li);
        });
    });
});

document.addEventListener('click', function(e){
    if(!input.contains(e.target) && !results.contains(e.target)){
        results.innerHTML='';
    }
});
</script>
<style>
#results {position:absolute; z-index:9999; top:100%; left:0; right:0; max-height:200px; overflow-y:auto; background:#fff; border:1px solid #ccc; margin:0; padding:0; list-style:none;}
#results li{padding:5px 10px; cursor:pointer;}
#results li:hover{background:#f0f0f0;}
</style>
