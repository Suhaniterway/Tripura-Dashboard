<?php
// tripura_dashboard.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ONGC Tripura Asset - Production Dashboard Chart View">
    <title>ONGC Tripura Asset – Production Dashboard</title>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-nav">
    <span>Asset Production Dashboard</span>
    <div class="nav-links">
        <a href="tripura_dashboard.php">Analytics Dashboard</a>
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container" style="padding: 24px; max-width: 1400px; margin: 0 auto;">

    <!-- TOP BOXES -->
    <div class="kpi-row" style="padding: 0; margin-bottom: 30px;">
        <div class="kpi-card card">
            <p>DPR Date</p>
            <h3>8 Dec 25</h3>
        </div>
        <div class="kpi-card card">
            <p>Production Rate</p>
            <h3>20 tpd</h3>
        </div>
        <div class="kpi-card card">
            <p>BE Asking Rate</p>
            <h3>18 tpd</h3>
        </div>
        <div class="kpi-card card">
            <p>KPI Asking Rate</p>
            <h3>22 tpd</h3>
        </div>
    </div>

    <!-- DPR ANALYSIS TABS -->
    <div class="tabs-row" style="margin: 0 0 20px 0;">
        <button class="active">Daily</button>
        <button>Weekly</button>
        <button>Monthly</button>
        <button>Yearly</button>
    </div>

    <!-- GRAPH SECTION -->
    <div class="graph-box" style="width: 100%; margin-bottom: 30px;">
        <h3 style="margin-top: 0; margin-bottom: 20px; color: var(--secondary-light);">GCS Production Trends</h3>
        <canvas id="tripuraChart" style="height: 380px; width: 100%;"></canvas>
    </div>

    <!-- WELL BUTTONS (TRIPURA WELLS) -->
    <div class="well-list">
        <button class="well-box active">Agartala Dome</button>
        <button class="well-box">Baramura</button>
        <button class="well-box">Konaban</button>
        <button class="well-box">Manikyanagar</button>
        <button class="well-box">Gojalia</button>
        <button class="well-box">Tichina</button>
        <button class="well-box">Konaban East</button>
    </div>

</div>

<script>
// Example chart
const ctx = document.getElementById('tripuraChart').getContext('2d');

Chart.defaults.color = 'rgba(255, 255, 255, 0.7)';
Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.15)';

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun","Jul","Aug","Sept"],
        datasets: [
            {
                label: "Actual",
                data: [18, 20, 22, 21, 23, 24, 25, 26],
                borderColor: '#00f5ff',
                backgroundColor: 'rgba(0, 245, 255, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: true
            },
            {
                label: "BE Target",
                data: [19, 21, 20, 22, 22, 23, 24, 25],
                borderColor: '#ff8f00',
                borderDash: [6, 4],
                borderWidth: 2,
                tension: 0.3
            },
            {
                label: "KPI Target",
                data: [20, 22, 23, 23, 24, 25, 26, 27],
                borderColor: '#00ff87',
                borderDash: [4, 4],
                borderWidth: 2,
                tension: 0.3
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                grid: { color: 'rgba(255,255,255,0.08)' }
            },
            y: {
                grid: { color: 'rgba(255,255,255,0.08)' }
            }
        },
        plugins: {
            legend: { 
                position: "bottom",
                labels: {
                    font: { family: 'Outfit' }
                }
            }
        }
    }
});
</script>

</body>
</html>
