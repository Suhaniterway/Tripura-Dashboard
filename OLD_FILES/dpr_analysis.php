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
<html>
<head>
<title>DPR Analysis</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* DOES NOT TOUCH YOUR EXISTING DESIGN */
.well-list {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}
.well-box {
    padding: 10px 15px;
    background: #e9f1f7;
    border: 1px solid #0b3c5d;
    cursor: pointer;
    font-weight: bold;
}
.well-box.active {
    background: #0b3c5d;
    color: #fff;
}
.graph-box {
    margin-top: 20px;
    padding: 15px;
    border: 1px solid #ccc;
}
</style>
</head>

<body>

<h2>DPR Analysis</h2>

<!-- ===== WELLS SECTION ===== -->
<div class="well-list">
<?php while ($w = mysqli_fetch_assoc($wells)) { ?>
    <a href="dpr_analysis.php?well_id=<?php echo $w['well_id']; ?>" style="text-decoration:none">
        <div class="well-box <?php if ($selected_well == $w['well_id']) echo 'active'; ?>">
            <?php echo $w['well_name']; ?>
        </div>
    </a>
<?php } ?>
</div>

<!-- ===== GRAPH SECTION ===== -->
<?php if ($selected_well == 0) { ?>

    <p><b>Please select a well to view DPR graphs.</b></p>

<?php } elseif (count($dates) == 0) { ?>

    <p><b>No DPR data available for this well.</b></p>

<?php } else { ?>

    <div class="graph-box">
        <h4>Oil, Gas & Water Production</h4>
        <canvas id="prodChart"></canvas>
    </div>

    <div class="graph-box">
        <h4>Pressure Trend</h4>
        <canvas id="pressureChart"></canvas>
    </div>

<?php } ?>

<script>
const labels = <?php echo json_encode($dates); ?>;
const oil = <?php echo json_encode($oil); ?>;
const gas = <?php echo json_encode($gas); ?>;
const water = <?php echo json_encode($water); ?>;
const pressure = <?php echo json_encode($pressure); ?>;

if (labels.length > 0) {

    new Chart(document.getElementById('prodChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { label: 'Oil', data: oil, tension: 0.4 },
                { label: 'Gas', data: gas, tension: 0.4 },
                { label: 'Water', data: water, tension: 0.4 }
            ]
        }
    });

    new Chart(document.getElementById('pressureChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { label: 'Pressure', data: pressure, tension: 0.4 }
            ]
        }
    });
}
</script>

</body>
</html>
