<?php
require_once "config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Well Utility</title>

<style>
body {
    font-family: Arial;
    padding: 20px;
    background: #f4f6f9;
}
table {
    border-collapse: collapse;
    width: 90%;
    background: #fff;
}
th, td {
    border: 1px solid #444;
    padding: 8px;
    text-align: center;
}
th {
    background: #2c3e50;
    color: white;
}
h2 {
    margin-bottom: 15px;
}
</style>

</head>

<body>

<h2>Well Utility</h2>

<table>
<tr>
    <th>Well Name</th>
    <th>Utility Type</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php
$sql = "SELECT well_name, utility_type, status, record_date 
        FROM utility_data
        ORDER BY record_date DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo "<tr>
            <td colspan='4'>MySQL Error: " . mysqli_error($conn) . "</td>
          </tr>";
}
elseif (mysqli_num_rows($result) == 0) {
    echo "<tr>
            <td colspan='4'>No Utility Data Found</td>
          </tr>";
}
else {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['well_name']}</td>
            <td>{$row['utility_type']}</td>
            <td>{$row['status']}</td>
            <td>{$row['record_date']}</td>
        </tr>";
    }
}
?>

</table>

</body>
</html>