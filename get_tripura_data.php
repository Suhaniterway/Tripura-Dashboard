<?php
include "db.php";

$well = $_GET['well'] ?? 'Agartala Dome';
$period = $_GET['period'] ?? 'daily';

$sql = "SELECT dpr_date, actual, be_target, kpi_target 
        FROM tripura_dpr 
        WHERE well_name='$well'
        ORDER BY dpr_date";

$res = $conn->query($sql);

$data = [
  "labels"=>[],
  "actual"=>[],
  "be"=>[],
  "kpi"=>[]
];

if($res){
  while($r = $res->fetch_assoc()){
    $data['labels'][] = $r['dpr_date'];
    $data['actual'][] = (float)$r['actual'];
    $data['be'][] = (float)$r['be_target'];
    $data['kpi'][] = (float)$r['kpi_target'];
  }
}

header('Content-Type: application/json');
echo json_encode($data);
