<?php
include_once __DIR__ . "/../config/db.php";

$stmt = $conn->prepare("
    INSERT INTO well_utility
    (well_name, utility_date, power_consumption_kwh,
     diesel_liters, water_usage_m3, remarks)
    VALUES (?,?,?,?,?,?)
");

$stmt->bind_param(
    "ssddds",
    $_POST['well_name'],
    $_POST['utility_date'],
    $_POST['power'],
    $_POST['diesel'],
    $_POST['water'],
    $_POST['remarks']
);

$stmt->execute();
echo "Utility data saved";
?>