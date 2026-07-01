<?php


/* Database Configuration */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sst_dashboard";   // ✅ use ONE database only

/* Create Connection */
$conn = new mysqli($host, $user, $pass, $db);

/* Check Connection */
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
