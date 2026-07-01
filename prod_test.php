<?php
//session_start();

/* ===== LOAD PRESSURE CSV ===== */
$csvFile = "./data/Pressure.csv";

$pressureData = [];

if (($h = fopen($csvFile, "r")) !== false) {
    fgetcsv($h);
    while (($r = fgetcsv($h)) !== false) {

        $date = trim($r[6]);
        $well = trim($r[2]);
        $sbhp = (float)$r[8];
        $fbhp = (float)$r[9];

        if ($well === '' || $date === '') continue;
        if ($sbhp == 0 && $fbhp == 0) continue;

        if (!isset($pressureData[$well])) {
            $pressureData[$well] = [
                'dates' => [],
                'SBHP' => [],
                'FBHP' => []
            ];
        }

        $pressureData[$well]['dates'][] = $date;
        $pressureData[$well]['SBHP'][]  = $sbhp;
        $pressureData[$well]['FBHP'][]  = $fbhp;
    }
    fclose($h);
}

echo "printing the contents of pressure data <br>";

print_r($pressureData);

echo "<br> <br>";

echo "Printing the pressureDATA well information <br>";

//print_r($pressureData[$well]);

var_dump($pressureData);

echo "<br> <br>" ;

//echo "printing pressure value for each well datawise <br>";

//print_r($pressureData[$dates]);

/* ===== FIELD → WELL MAP ===== */
$fieldMap = [
    "Agartala Dome" => ["AP","AG","AD"],
    "Baramura" => ["B","BM"],
    "Gojalia" => ["GO","GJ"],
    "Konaban" => ["RO","KB"],
    "Kunjaban" => ["KU","KJ"],
    "Manikyanagar" => ["MP","MN","RO"],
    "Sonamura" => ["SN"],
    "Sundulbari" => ["SD"],
    "Tichna" => ["TI","TC"]
];

$fieldWells = [];
foreach ($pressureData as $well => $v) {
    foreach ($fieldMap as $field => $prefixes) {
        foreach ($prefixes as $p) {
            if (stripos($well, $p) === 0) {
                $fieldWells[$field][] = $well;
            }
        }
    }
}
?>