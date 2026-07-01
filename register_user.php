<?php
include "db.php";

$username = "newuser";
$password = password_hash("welcome123", PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password) VALUES ('$username','$password')";
mysqli_query($conn, $sql);

echo "User created";
?>
