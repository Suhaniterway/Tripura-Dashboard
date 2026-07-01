<?php
session_start();
require_once "db.php";

/* 🔐 SESSION CHECK */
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
    <meta name="description" content="Well DB Utility data tables and telemetry information">
    <title>Well Utility - ONGC</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<div class="top-nav">
    <span>Well Database Utility</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container" style="padding: 24px; max-width: 1200px; margin: 30px auto;">
    <div class="card">
        <h3 style="margin-top: 0; margin-bottom: 24px; color: var(--secondary-light);">Well Utility Logs</h3>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Well Name</th>
                        <th>Utility Type</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT well_name, utility_type, status, record_date FROM utility_data ORDER BY record_date DESC";
                $result = mysqli_query($conn, $sql);

                /* ❌ TABLE DOES NOT EXIST */
                if ($result === false) {
                    echo "<tr>
                            <td colspan='4' class='error'>
                                Table <b>utility_data</b> does not exist in the database.
                                <br>Please create the table first.
                            </td>
                          </tr>";
                }

                /* ⚠️ NO RECORDS */
                elseif (mysqli_num_rows($result) == 0) {
                    echo "<tr>
                            <td colspan='4'>No Utility Data Found</td>
                          </tr>";
                }

                /* ✅ DATA FOUND */
                else {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td>" . htmlspecialchars($row['well_name']) . "</td>
                                <td>" . htmlspecialchars($row['utility_type']) . "</td>
                                <td>" . htmlspecialchars($row['status']) . "</td>
                                <td>" . htmlspecialchars($row['record_date']) . "</td>
                              </tr>";
                    }
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
