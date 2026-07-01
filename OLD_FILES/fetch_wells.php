<?php
include 'db.php';

$asset = $_GET['asset'];

$q = $conn->query("SELECT DISTINCT well_name FROM tripura_dpr WHERE asset='$asset'");

echo "<option>Select Well</option>";
while($row = $q->fetch_assoc()){
    echo "<option>".$row['well_name']."</option>";
}
?>
