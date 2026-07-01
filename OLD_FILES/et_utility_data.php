<?php
include_once __DIR__ . "/../config/db.php";

$sql = "SELECT * FROM well_utility ORDER BY utility_date DESC";
$res = $conn->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>