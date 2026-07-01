<?php
// tripura_dashboard.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ONGC Tripura Dashboard</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body {
        margin: 0;
        padding: 0;
        background: linear-gradient(135deg, #59306d, #8d4ba8, #c98ce8);
        font-family: 'Poppins', sans-serif;
        color: white;
    }

    .header-title {
        text-align: center;
        font-size: 32px;
        font-weight: 600;
        padding: 20px;
        text-shadow: 0px 2px 4px rgba(0,0,0,0.3);
    }

    .top-box-container {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 10px;
        flex-wrap: wrap;
    }

    .top-box {
        background: rgba(255, 255, 255, 0.3);
        padding: 18px 30px;
        width: 200px;
        border-radius: 18px;
        text-align: center;
        backdrop-filter: blur(6px);
        box-shadow: 0 3px 12px rgba(0,0,0,0.25);
    }

    .top-number {
        font-size: 35px;
        font-weight: 600;
    }

    .top-label {
        font-size: 16px;
        opacity: 0.9;
    }

    .graph-container {
        width: 90%;
        height: 380px;
        background: white;
        border-radius: 20px;
        margin: 30px auto;
        padding: 20px;
        color: black;
        box-shadow: 0px 4px 14px rgba(0,0,0,0.3);
    }

    /* --- DPR Tabs --- */
    .dpr-tabs {
        text-align: right;
        margin-right: 60px;
    }

    .dpr-btn {
        background: #6f3c85;
        border: none;
        padding: 8px 16px;
        color: white;
        border-radius: 12px;
        cursor: pointer;
        margin: 4px;
        font-size: 14px;
    }

    .dpr-btn:hover {
        background: #8b4fa6;
    }

    /* --- Well Buttons --- */
    .well-container {
        text-align: center;
        margin-top: 20px;
    }

    .well-btn {
        background: #442255;
        border: none;
        padding: 10px 22px;
        color: white;
        border-radius: 16px;
        margin: 6px;
        cursor: pointer;
        font-size: 15px;
        box-shadow: 0px 3px 10px rgba(0,0,0,0.28);
    }

    .well-btn.active {
        background: #c37ae2;
        font-weight: 600;
    }

    .well-btn:hover {
        background: #8a4fa2;
    }
</style>

</head>
<body>

<div class="header-title">ONGC Tripura Asset – Production Dashboard</div>

<!-- TOP BOXES -->
<div class="top-box-container">
    <div class="top-box">
        <div class="top-number">8 Dec 25</div>
        <div class="top-label">DPR Date</div>
    </div>

    <div class="top-box">
        <div class="top-number">20 tpd</div>
        <div class="top-label">Production Rate</div>
    </div>

    <div class="top-box">
        <div class="top-number">18 tpd</div>
        <div class="top-label">BE Asking Rate</div>
    </div>

    <div class="top-box">
        <div class="top-number">22 tpd</div>
        <div class="top-label">KPI Asking Rate</div>
    </div>
</div>

<!-- DPR ANALYSIS TABS -->
<div class="dpr-tabs">
    <button class="dpr-btn">Daily</button>
    <button class="dpr-btn">Weekly</button>
    <button class="dpr-btn">Monthly</button>
    <button class="dpr-btn">Yearly</button>
</div>

<!-- GRAPH SECTION -->
<div class="graph-container">
    <canvas id="tripuraChart"></canvas>
</div>

<!-- WELL BUTTONS (TRIPURA WELLS) -->
<div class="well-container">
    <button class="well-btn active">Agartala Dome</button>
    <button class="well-btn">Baramura</button>
    <button class="well-btn">Konaban</button>
    <button class="well-btn">Manikyanagar</button>
    <button class="well-btn">Gojalia</button>
    <button class="well-btn">Tichina</button>
    <button class="well-btn">Konaban East</button>
</div>

<script>
// Example chart (replace with DB values later)
const ctx = document.getElementById('tripuraChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun","Jul","Aug","Sept"],
        datasets: [
            {
                label: "Actual",
                data: [18, 20, 22, 21, 23, 24, 25, 26],
                borderWidth: 3
            },
            {
                label: "BE Target",
                data: [19, 21, 20, 22, 22, 23, 24, 25],
                borderWidth: 3
            },
            {
                label: "KPI Target",
                data: [20, 22, 23, 23, 24, 25, 26, 27],
                borderWidth: 3
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: "bottom" }
        }
    }
});
</script>

</body>
</html>
