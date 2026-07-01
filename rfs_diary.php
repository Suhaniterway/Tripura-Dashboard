<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>RFS Diary</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="RFS Diary - Well and Reservoir sand-level analytics sidebar console">
    <title>RFS Diary - ONGC</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<div class="top-nav">
    <span>RFS Diary Console</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main-layout">

    <!-- LEFT SIDE PANEL -->
    <div class="left-panel">
        <h3>Analysis</h3>

        <a href="wellwise_analysis.php" class="menu-item">
            Wellwise Analysis
        </a>

        <a href="sandwise_analysis.php" class="menu-item">
            Sandwise Analysis
        </a>
    </div>

    <!-- CENTER AREA -->
    <div class="content-area">
        Select an analysis from the left panel
    </div>

</div>

</body>
</html>
