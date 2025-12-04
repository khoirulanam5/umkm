<?php
if (!isset($_GET['q'])) exit;

$q = urlencode($_GET['q']);

// Batas wilayah Kudus, Jawa Tengah
$viewbox = "110.6000,-6.5000,111.0000,-6.9000"; // lon_min,lat_max,lon_max,lat_min

$url = "https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&extratags=1&q={$q}&viewbox={$viewbox}&bounded=1";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_USERAGENT, 'UMKM-Dashboard'); 
$output = curl_exec($ch);
curl_close($ch);

$data = json_decode($output,true);
$result = [];

foreach($data as $item){
    $type = $item['type'] ?? '';
    $class = $item['class'] ?? '';
    $address = $item['address'] ?? [];

    if(in_array($type,['restaurant','cafe','fast_food','pub','bar','hotel','shop','amenity','building','road','street','place','commercial','office']) || 
       in_array($class,['place','building','highway','amenity','shop'])){

        $plus_code = $item['extratags']['plus_code'] ?? '';
        $postcode = $address['postcode'] ?? '';

        $display = '';
        if($plus_code) $display .= $plus_code . ', ';
        if(!empty($item['display_name'])) $display .= $item['display_name'];
        if($postcode) $display .= ' (' . $postcode . ')';

        $result[] = [
            'display_name'=>$display,
            'lat'=>$item['lat'],
            'lon'=>$item['lon']
        ];
    }
}

$result = array_slice($result,0,10);

header('Content-Type: application/json');
echo json_encode($result);
