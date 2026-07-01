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
<title>Comprehensive Analysis</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        min-height: 100vh;
        background: linear-gradient(to right, #c97a3a, #a8602f);
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .wrapper {
        width: 100%;
        padding: 30px 50px;
        box-sizing: border-box;
        position: relative;
    }

    .header {
        text-align: center;
        margin-bottom: 80px;
        color: white;
    }

    .cards {
        display: flex;
        justify-content: space-evenly;
        align-items: center;
        margin-top: 50px;
    }

    .card {
        background: #e6e6e6;
        width: 280px;
        height: 170px;
        border-radius: 25px;
        box-shadow: inset 0 0 0 1px #cfcfcf;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    .card:hover {
        transform: scale(1.05);
    }
</style>

<style>
.top-header{
    height:64px;
    background:linear-gradient(90deg,#0f172a,#020617);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 28px;
    box-shadow:0 4px 14px rgba(0,0,0,0.35);
    position:relative;
    z-index:1000;
}

.header-title{
    font-size:22px;
    font-weight:700;
    letter-spacing:0.4px;
}

.header-actions{
    display:flex;
    gap:22px;
}

.header-actions a{
    color:#fff;
    text-decoration:none;
    font-size:16px;
    font-weight:600;
}

.header-actions a:hover{
    text-decoration:underline;
}
</style>

<!-- ✅ ONLY OVERRIDE (NO REMOVAL / NO DESIGN CHANGE) -->
<style>
/* FULL WIDTH BLUE MARGIN LINE */
.top-header{
    width:100%;
    margin:0;
    border-radius:0;
}

/* KEEP HEADER FIXED VISUALLY */
.wrapper{
    padding-top:0;
}

/* ENSURE BUTTONS STAY RIGHT & WHITE */
.header-actions a{
    color:#ffffff !important;
}
</style>

</head>

<body>

<div class="wrapper">

    <!-- BLUE HEADER LINE -->
    <div class="top-header">
        <div class="header-title">Comprehensive Analysis</div>
        <div class="header-actions">
            <a href="index.php">Home</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="cards">
        <div class="card" onclick="location.href='wellwise_analysis.php'">
            Wellwise Analysis
        </div>

        <div class="card" onclick="location.href='reservoir_analysis.php'">
            Reservoir Analysis
        </div>
    </div>

</div>

</body>
</html>