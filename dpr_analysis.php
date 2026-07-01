<?php
include 'db.php';

/* Fetch all wells */
$wells = mysqli_query($conn, "
    SELECT w.well_id, w.well_name, f.field_name
    FROM wells w
    JOIN fields f ON w.field_id = f.field_id
");

/* Selected well */
$selected_well = isset($_GET['well_id']) ? intval($_GET['well_id']) : 0;

$dates = $oil = $gas = $water = $pressure = [];

if ($selected_well > 0) {
    $dprQuery = mysqli_query($conn, "
        SELECT report_date, oil_production, gas_production, water_production, pressure
        FROM dpr_analysis
        WHERE well_id = $selected_well
        ORDER BY report_date
    ");

    while ($row = mysqli_fetch_assoc($dprQuery)) {
        $dates[] = $row['report_date'];
        $oil[] = $row['oil_production'];
        $gas[] = $row['gas_production'];
        $water[] = $row['water_production'];
        $pressure[] = $row['pressure'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Detailed DPR well production and pressure charts">
    <title>DPR Analysis - ONGC</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="top-nav">
    <span>DPR Analysis Console</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container" style="padding: 24px; max-width: 1200px; margin: 30px auto;">
    <h3 style="text-align: center; margin-top: 0; margin-bottom: 24px; color: var(--secondary-light);">Wellwise Daily Production Records</h3>

    <!-- ===== WELLS SECTION ===== -->
    <div class="well-list">
    <?php while ($w = mysqli_fetch_assoc($wells)) { ?>
        <a href="dpr_analysis.php?well_id=<?php echo $w['well_id']; ?>" style="text-decoration:none">
            <div class="well-box <?php if ($selected_well == $w['well_id']) echo 'active'; ?>">
                <?php echo htmlspecialchars($w['well_name']); ?>
            </div>
        </a>
    <?php } ?>
    </div>

    <!-- ===== GRAPH SECTION ===== -->
    <?php if ($selected_well == 0) { ?>
        <p style="text-align: center; font-weight: 600; color: var(--text-muted); margin-top: 40px;">Please select a well above to render telemetric charts.</p>
    <?php } elseif (count($dates) == 0) { ?>
        <p style="text-align: center; font-weight: 600; color: var(--kpi-red); margin-top: 40px;">No DPR logs available in DB for the selected well.</p>
    <?php } else { ?>
        <div class="graph-box" style="margin-bottom: 30px;">
            <h4 style="margin-top: 0; margin-bottom: 20px; color: var(--secondary-light);">Oil, Gas & Water Production</h4>
            <canvas id="prodChart" style="height: 320px; width: 100%;"></canvas>
        </div>

        <div class="graph-box">
            <h4 style="margin-top: 0; margin-bottom: 20px; color: var(--secondary-light);">Pressure Trend</h4>
            <canvas id="pressureChart" style="height: 320px; width: 100%;"></canvas>
        </div>
    <?php } ?>
</div>

<script>
const labels = <?php echo json_encode($dates); ?>;
const oil = <?php echo json_encode($oil); ?>;
const gas = <?php echo json_encode($gas); ?>;
const water = <?php echo json_encode($water); ?>;
const pressure = <?php echo json_encode($pressure); ?>;

if (labels.length > 0) {
    Chart.defaults.color = 'rgba(255, 255, 255, 0.7)';
    Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.15)';

    new Chart(document.getElementById('prodChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { 
                    label: 'Oil', 
                    data: oil, 
                    borderColor: '#ff8f00', 
                    backgroundColor: 'rgba(255, 143, 0, 0.05)',
                    borderWidth: 3, 
                    tension: 0.3,
                    fill: true 
                },
                { 
                    label: 'Gas', 
                    data: gas, 
                    borderColor: '#00f5ff', 
                    backgroundColor: 'rgba(0, 245, 255, 0.05)',
                    borderWidth: 3, 
                    tension: 0.3,
                    fill: true 
                },
                { 
                    label: 'Water', 
                    data: water, 
                    borderColor: '#3b82f6', 
                    borderWidth: 2, 
                    borderDash: [5, 5],
                    tension: 0.3 
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { grid: { color: 'rgba(255,255,255,0.08)' } },
                y: { grid: { color: 'rgba(255,255,255,0.08)' } }
            },
            plugins: {
                legend: { labels: { font: { family: 'Outfit' } } }
            }
        }
    });

    new Chart(document.getElementById('pressureChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { 
                    label: 'Pressure', 
                    data: pressure, 
                    borderColor: '#00ff87', 
                    backgroundColor: 'rgba(0, 255, 135, 0.1)',
                    borderWidth: 3, 
                    tension: 0.3,
                    fill: true 
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { grid: { color: 'rgba(255,255,255,0.08)' } },
                y: { grid: { color: 'rgba(255,255,255,0.08)' } }
            },
            plugins: {
                legend: { labels: { font: { family: 'Outfit' } } }
            }
        }
    });
}
</script>

</body>
</html>
