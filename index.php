<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Peta Persebaran Hotel Manado</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* HEADER */
        .header {
            background: linear-gradient(90deg, #1e3c72, #2a5298);
            color: white;
            text-align: center;
            padding: 15px;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        /* MAP */
        #map {
            height: calc(100vh - 70px);
        }

        /* LEGEND */
        .legend {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: white;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            font-size: 14px;
        }

        .legend div {
            margin-bottom: 5px;
        }

        .dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 5px;
        }

        .blue { background: blue; }
        .green { background: green; }
        .red { background: red; }

    </style>
</head>

<body>

<div class="header">
    🏨 PETA PERSEBARAN HOTEL BINTANG 3–5 DI KOTA MANADO
</div>

<div id="map"></div>

<!-- LEGEND -->
<div class="legend">
    <b>Keterangan:</b><br>
    <div><span class="dot blue"></span> Bintang 3</div>
    <div><span class="dot green"></span> Bintang 4</div>
    <div><span class="dot red"></span> Bintang 5</div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

// MAP
var map = L.map('map').setView([1.48, 124.84], 13);

// OSM
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: 'OpenStreetMap'
}).addTo(map);

<?php
$query = mysqli_query($conn, "SELECT * FROM hotel");
while ($data = mysqli_fetch_array($query)) {
?>

// WARNA ICON
var warnaIcon;
if (<?= $data['bintang']; ?> == 3) warnaIcon = "blue";
else if (<?= $data['bintang']; ?> == 4) warnaIcon = "green";
else warnaIcon = "red";

// ICON PIN
var icon = new L.Icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-' + warnaIcon + '.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.7.1/dist/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41]
});

// MARKER
var marker = L.marker([<?= $data['latitude']; ?>, <?= $data['longitude']; ?>], {icon: icon}).addTo(map);

// TOOLTIP
marker.bindTooltip("<?= $data['nama']; ?>");

// POPUP
marker.bindPopup("<b><?= $data['nama']; ?></b><br>Bintang: <?= $data['bintang']; ?>");

<?php } ?>

</script>

</body>
</html>