<?php
include "config/db.php";
$data = $conn->query("SELECT * FROM well_testing_diary");
?>
<!DOCTYPE html>
<html>
<head><title>Well Testing Diary</title></head>
<body>

<h3>Well Testing Diary</h3>

<table border="1" cellpadding="6">
<tr>
<th>Date</th><th>Oil</th><th>Gas</th><th>Water</th>
</tr>

<?php while($r = $data->fetch_assoc()) { ?>
<tr>
<td><?= $r['test_date'] ?></td>
<td><?= $r['oil_rate'] ?></td>
<td><?= $r['gas_rate'] ?></td>
<td><?= $r['water_rate'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>