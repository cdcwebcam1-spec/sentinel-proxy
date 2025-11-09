<?php
// Proxy per Sentinel-2 (Copernicus Dataspace) - Città di Castello
header("Content-Type: image/jpeg");

// Coordinate e area
$lat = 43.4633;
$lon = 12.2415;
$bbox = ($lon - 0.1) . "," . ($lat - 0.1) . "," . ($lon + 0.1) . "," . ($lat + 0.1);
$date = date("Y-m-d");

// URL API Copernicus Dataspace - Sentinel-2 L2A True Color
$url = "https://sh.dataspace.copernicus.eu/ogc/wms/3295f0eb-9ff6-4e54-b2ec-5e217e102016"
     . "?SERVICE=WMS&REQUEST=GetMap&LAYERS=TRUE_COLOR&MAXCC=90"
     . "&WIDTH=1024&HEIGHT=1024&SRS=EPSG:4326"
     . "&BBOX=$bbox&FORMAT=image/jpeg&TIME=$date";

// Recupera immagine
$image = @file_get_contents($url);

if (!$image) {
    header("Content-Type: text/plain");
    echo "Errore nel recupero immagine Sentinel-2.";
    exit;
}

echo $image;
?>
