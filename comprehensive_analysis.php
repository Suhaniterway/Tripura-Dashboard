<?php
session_start();

/* ===== SESSION CHECK ===== */
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Access Production and Reservoir analysis telemetry models for the Tripura Asset">
    <title>Comprehensive Analysis - ONGC</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="top-nav">
    <span>Comprehensive Analysis Console</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container" style="padding: 24px; max-width: 1200px; margin: 50px auto;">
    <h3 style="text-align: center; margin-top: 0; margin-bottom: 40px; color: var(--secondary-light);">Analytical Gateways</h3>
    
    <div class="cards">
        <div class="card" onclick="location.href='production_analysis.php'">
            <h4>Production Analysis</h4>
        </div>

        <div class="card" onclick="location.href='reservoir_analysis.php'">
            <h4>Reservoir Analysis</h4>
        </div>
    </div>
</div>

</body>
</html>