<?php
include 'db.php';

$asset = $_GET['asset'];
$well = $_GET['well'];

$q = $conn->query("SELECT * FROM tripura_dpr WHERE asset='$asset' AND well_name='$well'");

if($q->num_rows == 0){
    echo "No data found";
    exit;
}

echo "<table>
<tr>
<th>Date</th>
<th>Actual</th>
<th>BE Target</th>
<th>KPI Target</th>
</tr>";

while($row = $q->fetch_assoc()){
    echo "<tr>
    <td>{$row['dpr_date']}</td>
    <td>{$row['actual']}</td>
    <td>{$row['be_target']}</td>
    <td>{$row['kpi_target']}</td>
    </tr>";
}
echo "</table>";
?>
<?php
include 'db.php';

$wells = $_POST['wells'] ?? [];
$type  = $_POST['type'] ?? 'oil';

$response = [];

foreach($wells as $well){
    $sql = "SELECT year,$type FROM well_production 
            WHERE well_name='$well' ORDER BY year";
    $res = $conn->query($sql);

    $years = [];
    $vals  = [];

    while($row = $res->fetch_assoc()){
        $years[] = $row['year'];
        $vals[]  = $row[$type];
    }

    $response[] = [
        "label"=>$well,
        "years"=>$years,
        "values"=>$vals
    ];
}

echo json_encode($response);
