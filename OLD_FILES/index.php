<?php
session_start();

/* 🔐 SESSION CHECK */
$loggedIn = isset($_SESSION['login']);
$username = $_SESSION['username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ONGC - Well Data Analytics</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: radial-gradient(circle at top left, #207891ff, #1fbc82ff);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 90px; /* space for blue bar */
}

/* ===================== */
/* 🔵 TOP BLUE BAR */
/* ===================== */
.top-blue-bar{
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 60px;
    background: linear-gradient(90deg,#0f172a,#020617);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    box-sizing: border-box;
    z-index: 10000;
}

.top-blue-bar span{
    color:#fff;
    font-weight:600;
}

.top-blue-bar a{
    color:#fff;
    text-decoration:none;
    font-weight:600;
    margin-left:22px;
}

.top-blue-bar a:hover{
    text-decoration:underline;
}

/* push change password + logout to right */
.top-blue-bar a.change-pass{
    margin-left:auto;
}

/* ===================== */

.container {
    width: 90%;
    max-width: 1300px;
    text-align: center;
}

.title-main {
    color: white;
    font-size: 70px;
    font-weight: bold;
    letter-spacing: 3px;
    margin-bottom: 0px;
}

.title-sub {
    color: white;
    margin-top: 5px;
    font-size: 28px;
    letter-spacing: 2px;
}

.grid {
    margin-top: 40px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
}

.card-link {
    text-decoration: none;
    color: inherit;
    display: block;
}

.card {
    background: white;
    height: 180px;
    border-radius: 35px;
    box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
    transition: 0.3s;
    padding: 18px;
    cursor: pointer;
}

.card:hover {
    transform: scale(1.05);
}

.card img {
    width: 100%;
    height: 110px;
    object-fit: cover;
    border-radius: 25px;
}

.title {
    font-size: 20px;
    font-weight: bold;
    margin-top: 12px;
    position: relative;
    padding-left: 38px;
}

.title::before{
    content:"";
    position:absolute;
    left:0;
    top:50%;
    transform:translateY(-50%);
    width:26px;
    height:26px;
    background-size:contain;
    background-repeat:no-repeat;
}

.grid a:nth-child(1) .title::before{ background-image:url('assets/icons/tripura.png'); }
.grid a:nth-child(2) .title::before{ background-image:url('assets/icons/history.png'); }
.grid a:nth-child(3) .title::before{ background-image:url('assets/icons/utility.png'); }
.grid a:nth-child(4) .title::before{ background-image:url('assets/icons/testing.png'); }
.grid a:nth-child(5) .title::before{ background-image:url('assets/icons/workover.png'); }
.grid a:nth-child(6) .title::before{ background-image:url('assets/icons/rfs.png'); }
.grid a:nth-child(7) .title::before{ background-image:url('assets/icons/analysis.png'); }
.grid a:nth-child(8) .title::before{ background-image:url('assets/icons/map.png'); }

.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.85);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.modal {
    background: #111;
    color: #fff;
    padding: 25px 35px;
    border-radius: 12px;
    border: 2px solid #29a19fff;
    text-align: center;
}

.modal a {
    background: #39b67cff;
    color: #000;
    padding: 8px 20px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}

/* 🔰 LOGO – moved more towards LEFT */
.ongc-logo {
    position: absolute;
    top: 20%;
    left: 0;
    padding-left: 30px;   /* ⬅ reduced from 300px */
    transform: translateY(-10%);
    height: 8opx;
}
</style>
</head>

<body>

<?php if ($loggedIn) { ?>
<!-- 🔵 TOP BAR -->
<div class="top-blue-bar">
    <span>Welcome,  <?= htmlspecialchars($username) ?></span>
    <a href="change_password.php" class="change-pass">Change Password</a>
    <a href="logout.php">Logout</a>
</div>
<?php } ?>

<div class="container">

    <div class="title-main">
        <img src="image.ongc/ongc_logo.jpg.png" class="ongc-logo" alt="ONGC Logo">
        ONGC
    </div>

    <div class="title-sub">Well Data Analytics</div>

    <div class="grid">

        <a href="tripura_dashboard.php" class="card-link">
            <div class="card">
                <img src="image.ongc/tripura.png.png">
                <div class="title">Tripura Dashboard</div>
            </div>
        </a>

        <a href="wellwise_data_history.php" class="card-link">
            <div class="card">
                <img src="image.ongc/history.png.png">
                <div class="title">Wellwise Data History</div>
            </div>
        </a>

        <a href="well_utility.php" class="card-link">
            <div class="card">
                <img src="image.ongc/utility.png.png">
                <div class="title">Well DB Utility</div>
            </div>
        </a>

        <a href="well_testing_diary.php" class="card-link">
            <div class="card">
                <img src="image.ongc/testing.png.png">
                <div class="title">Well Testing Diary</div>
            </div>
        </a>

        <a href="workover_diary.php" class="card-link">
            <div class="card">
                <img src="image.ongc/workover.png.png">
                <div class="title">Workover Diary</div>
            </div>
        </a>

        <a href="rfs_diary.php" class="card-link">
            <div class="card">
                <img src="image.ongc/rfs.png.png">
                <div class="title">RFS Diary</div>
            </div>
        </a>

        <a href="comprehensive_analysis.php" class="card-link">
            <div class="card">
                <img src="image.ongc/analysis.png.png">
                <div class="title">Comprehensive Analysis</div>
            </div>
        </a>

        <a href="location_map.php" class="card-link">
            <div class="card">
                <img src="image.ongc/map.png.png">
                <div class="title">Location Map</div>
            </div>
        </a>

    </div>
</div>

<?php if (!$loggedIn) { ?>
<div class="overlay">
    <div class="modal">
        <p>Please login before proceeding</p>
        <small>For creation of account, contact your local administrator</small>
        <br><br>
        <a href="login.php">Login</a>
    </div>
</div>
<?php } ?>

</body>
</html>
