<?php
session_start();
require_once 'db.php';

/* =============================
   FETCH WELL LOCATIONS
============================= */

$wells = [];

/* Check if wells table exists */
$checkTable = mysqli_query($conn, "SHOW TABLES LIKE 'wells'");

if ($checkTable && mysqli_num_rows($checkTable) > 0) {

    $sql = "SELECT id, name, lat, lng FROM wells";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $wells = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Well location telemetry and geographic coordinates for Tripura Asset wells">
    <title>Well Location Map - ONGC</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .well-location-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 18px;
            margin-top: 24px;
        }

        .location-pin {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(0, 245, 255, 0.18);
            border-radius: 14px;
            padding: 18px 22px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            transition: box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .location-pin:hover {
            box-shadow: 0 0 22px rgba(0, 245, 255, 0.14);
            border-color: rgba(0, 245, 255, 0.4);
        }

        .location-pin .pin-name {
            font-size: 1rem;
            font-weight: 700;
            color: #e2e8f0;
            letter-spacing: 0.5px;
        }

        .location-pin .pin-coords {
            font-size: 0.82rem;
            color: rgba(0, 245, 255, 0.75);
            font-family: 'Space Grotesk', monospace;
        }

        .location-pin .pin-label {
            font-size: 0.74rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .no-data-card {
            text-align: center;
            padding: 60px 24px;
            color: var(--text-muted);
        }

        .no-data-card .no-data-icon {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .map-placeholder-notice {
            background: rgba(255, 143, 0, 0.07);
            border: 1px solid rgba(255, 143, 0, 0.25);
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 0.85rem;
            color: rgba(255, 200, 100, 0.9);
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>

<body>

<div class="top-nav">
    <span>Well Location Map</span>
    <div class="nav-links">
        <a href="index.php">← Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container" style="padding: 28px; max-width: 1300px; margin: 36px auto;">
    <h3 style="text-align: center; margin-top: 0; margin-bottom: 6px; color: var(--secondary-light);">Geospatial Well Registry</h3>
    <p style="text-align: center; color: var(--text-muted); margin-bottom: 32px; font-size: 0.9rem;">Coordinate telemetry for all tracked wells in the Tripura Asset</p>

    <div class="map-placeholder-notice">
        <span>⚠️</span>
        <span>Interactive map integration pending — currently displaying static coordinate registry. Contact system admin to enable live map view.</span>
    </div>

    <?php if (empty($wells)) { ?>
        <div class="no-data-card">
            <div class="no-data-icon">📍</div>
            <p style="font-size: 1rem; font-weight: 600; color: var(--text-muted);">No well location data found in registry</p>
            <p style="font-size: 0.82rem; color: var(--text-muted);">The <code>wells</code> table either does not exist or contains no coordinate records.</p>
        </div>
    <?php } else { ?>
        <div class="well-location-grid">
        <?php foreach ($wells as $w) { ?>
            <div class="location-pin">
                <div class="pin-label">Well ID: <?= htmlspecialchars($w['id']) ?></div>
                <div class="pin-name"><?= htmlspecialchars($w['name']) ?></div>
                <div class="pin-coords">
                    Lat: <?= htmlspecialchars($w['lat']) ?> &nbsp;|&nbsp; Lng: <?= htmlspecialchars($w['lng']) ?>
                </div>
            </div>
        <?php } ?>
        </div>
    <?php } ?>
</div>

</body>
</html>
