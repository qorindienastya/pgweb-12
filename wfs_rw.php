<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Tambahkan srsName=EPSG:4326 agar koordinat poligon terbaca langsung oleh Leaflet
$url = "https://geoportal.magelangkota.go.id/geoserver/wfs?service=WFS&version=1.0.0&request=GetFeature&typeName=geonode:batas_administrasi_rw_kota_magelang_tahun_2021&outputFormat=application/json&srsName=EPSG:4326";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL,$url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
curl_setopt($ch, CURLOPT_TIMEOUT, 25);
$response = curl_exec($ch);
curl_close($ch);

echo $response ? $response : '{"type":"FeatureCollection","features":[]}';
?>