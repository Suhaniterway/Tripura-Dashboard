<?php
require_once 'db.php';
$res = $mysqli->query("SELECT id, name, lat, lng FROM wells");
$wells = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Location Map</title>
<link rel="stylesheet" href="style.css">
<style>.map-wrap{width:85%;margin:30px auto;background:rgba(0,0,0,0.35);padding:18px;border-radius:12px;color:#fff}</style>
</head>
<body>
<a href="index.php" class="btn" style="margin:18px">← Back</a>
<div class="map-wrap">
    <h2>Location Map (Tripura / all)</h2>
    <p>This page shows wells — embedded static map (placeholder).</p>

    <!-- Basic list and a simple static "map" placeholder. You can replace with Leaflet/Google Maps later. -->
    <ul>
    <?php foreach($wells as $w): ?>
        <li><?=htmlspecialchars($w['name'])?> — <?=htmlspecialchars($w['lat'])?>, <?=htmlspecialchars($w['lng'])?></li>
    <?php endforeach; ?>
    </ul>
</div>
</body>
</html>
