<?php
// proxy sederhana untuk Nominatim
if(!isset($_GET['q'])) { echo json_encode([]); exit; }

$q = urlencode($_GET['q']);
$url = "https://nominatim.openstreetmap.org/search?format=json&q={$q}";

// Ambil data dari Nominatim
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_USERAGENT, 'UMKM-Dashboard'); // wajib pakai user-agent
$output = curl_exec($ch);
curl_close($ch);

// tampilkan JSON
header('Content-Type: application/json');
echo $output;
