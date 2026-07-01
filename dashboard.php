<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ONGC Well Data Analytics</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>ONGC</h1>
    <h2>Well Data Analytics</h2>

    <div class="grid">

        <a href="tripura_dashboard.php" class="card">Tripura Dashboard</a>
        <a href="wellwise_history.php" class="card">Wellwise Data History</a>
        <a href="well_utility.php" class="card">Well Utility</a>

        <a href="location_map.php" class="card">Location Map</a>
        <a href="well_testing.php" class="card">Well Testing Diary</a>
        <a href="well_stimulation.php" class="card">Well Stimulation Diary</a>

    </div>
</div>

</body>
</html>

<?php
include "db.php";
if (!isset($_SESSION['cpf'])) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ONGC Dashboard</title>
</head>
<body>

<h1>Welcome to ONGC Asset Dashboard</h1>

<a href="logout.php">Logout</a>

</body>
</html>
