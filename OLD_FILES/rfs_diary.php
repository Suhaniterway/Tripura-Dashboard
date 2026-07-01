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

<style>
body{
    margin:0;
    font-family:"Segoe UI", Arial, sans-serif;
    background:linear-gradient(135deg,#0f766e,#16a34a);
}

/* HEADER */
.header{
    background:#0f172a;
    color:white;
    padding:12px 24px;
    font-size:20px;
    font-weight:600;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header-links a{
    color:#fff;
    text-decoration:none;
    margin-left:20px;
    font-size:14px;
    font-weight:500;
}

.header-links a:hover{
    text-decoration:underline;
}

/* MAIN LAYOUT */
.main-layout{
    display:flex;
    height:calc(100vh - 56px);
}

/* LEFT PANEL */
.left-panel{
    width:230px;
    background:#0f172a;
    padding:20px 15px;
    box-shadow:4px 0 12px rgba(0,0,0,0.25);
}

.left-panel h3{
    color:#e5e7eb;
    font-size:14px;
    font-weight:600;
    margin-bottom:18px;
    text-transform:uppercase;
    letter-spacing:0.5px;
}

/* LEFT MENU ITEMS */
.menu-item{
    background:#020617;
    color:white;
    padding:12px 14px;
    border-radius:8px;
    margin-bottom:12px;
    text-decoration:none;
    display:block;
    font-size:14px;
    font-weight:600;
    transition:0.25s;
}

.menu-item:hover{
    background:#1e293b;
}

/* CENTER CONTENT */
.content-area{
    flex:1;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:18px;
    font-weight:500;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <span>RFS Diary</span>
    <div class="header-links">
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
