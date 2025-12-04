<?php
/**
 * File: generate_id.php
 * Fungsi untuk membuat ID unik dengan format PREFIX + angka (contoh: USR001, PRD005)
 */

/**
 * Fungsi generateId
 *
 * @param mysqli $conn   Koneksi database
 * @param string $table  Nama tabel (contoh: 'users', 'produk')
 * @param string $column Nama kolom ID (contoh: 'id_user', 'id_produk')
 * @param string $prefix Awalan ID (contoh: 'USR', 'PRD')
 * @param int $length    Panjang angka di belakang prefix (default: 3 -> 001)
 * @return string        ID unik baru
 */
function generateId($conn, $table, $column, $prefix, $length = 3)
{
    // Ambil ID terakhir berdasarkan prefix
    $query = "SELECT $column FROM $table WHERE $column LIKE '$prefix%' ORDER BY $column DESC LIMIT 1";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Ambil angka setelah prefix, tambahkan 1
        $lastNumber = intval(substr($row[$column], strlen($prefix))) + 1;
    } else {
        $lastNumber = 1; // Jika belum ada data, mulai dari 1
    }

    // Format angka agar tetap memiliki nol di depan (misal 001, 002)
    $newId = $prefix . str_pad($lastNumber, $length, '0', STR_PAD_LEFT);
    return $newId;
}
?>
