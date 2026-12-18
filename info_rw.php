<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$bbox   = isset($_GET['bbox']) ? $_GET['bbox'] : '';
$width  = isset($_GET['width']) ? intval($_GET['width']) : 0;
$height = isset($_GET['height']) ? intval($_GET['height']) : 0;
$x      = isset($_GET['x']) ? intval($_GET['x']) : 0;
$y      = isset($_GET['y']) ? intval($_GET['y']) : 0;

$url = "https://geoportal.magelangkota.go.id/geoserver/wms" .
       "?service=WMS&version=1.1.1&request=GetFeatureInfo" .
       "&layers=geonode:batas_administrasi_rw_kota_magelang_tahun_2021" .
       "&query_layers=geonode:batas_administrasi_rw_kota_magelang_tahun_2021" .
       "&feature_count=1" .
       "&info_format=application/json" .
       "&srs=EPSG:4326" .
       "&bbox=" . urlencode($bbox) .
       "&width=" . $width .
       "&height=" . $height .
       "&x=" . $x .
       "&y=" . $y;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
$response = curl_exec($ch);
curl_close($ch);

echo $response ? $response : '{"features":[]}';
?>