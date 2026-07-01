<?php
session_start();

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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Wellwise pressure performance analysis, comparing static and flowing bottom hole pressures">
    <title>Wellwise Analysis - ONGC</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="top-nav">
    <span>Wellwise Pressure Analysis</span>
    <div class="nav-links">
        <a href="change_password.php">Change Password</a>
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="selector-box">

    <div class="selector-group">
        <label>Field</label>
        <select id="fieldSelect">
            <option value="">Select Field</option>
            <?php foreach($fieldWells as $f=>$w): ?>
                <option value="<?= $f ?>"><?= $f ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="selector-group">
        <label>Well</label>
        <div class="multi-select" id="wellBox">Select Well</div>
        <div class="multi-options" id="wellOptions"></div>
    </div>

    <button onclick="loadGraph()">Proceed</button>
</div>

<div class="graph-box" id="graphBox">
    <canvas id="wellChart" height="120"></canvas>
</div>

<script>
const FIELD_WELLS = <?= json_encode($fieldWells) ?>;
const DATA = <?= json_encode($pressureData) ?>;

const fieldSel = document.getElementById("fieldSelect");
const wellBox  = document.getElementById("wellBox");
const options  = document.getElementById("wellOptions");

let selectedWells = [];

fieldSel.onchange = () => {
    options.innerHTML = "";
    selectedWells = [];
    wellBox.textContent = "Select Well";

    if(!fieldSel.value) return;

    FIELD_WELLS[fieldSel.value].forEach(w=>{
        const lbl = document.createElement("label");
        lbl.innerHTML = `<input type="checkbox" value="${w}"> ${w}`;
        options.appendChild(lbl);
    });
};

wellBox.onclick = () => {
    options.style.display = options.style.display === "block" ? "none" : "block";
};

options.onclick = (e) => {
    if(e.target.tagName === "INPUT"){
        selectedWells = Array.from(options.querySelectorAll("input:checked"))
            .map(i => i.value);

        wellBox.textContent = selectedWells.length
            ? selectedWells.join(", ")
            : "Select Well";
    }
};

document.addEventListener("click", e=>{
    if(!e.target.closest(".selector-group")){
        options.style.display = "none";
    }
});

let chart = null;
const colors = ['#00f5ff', '#ff8f00', '#00ff87', '#ff3366', '#d000ff', '#ffff00'];

function loadGraph(){
    if(selectedWells.length === 0){
        alert("Please select at least one well");
        return;
    }

    document.getElementById("graphBox").style.display = "block";
    if(chart) chart.destroy();

    let datasets = [];
    let labels = DATA[selectedWells[0]].dates;

    selectedWells.forEach((w, idx)=>{
        const baseColor = colors[idx % colors.length];
        datasets.push(
            { 
                label:`${w} - SBHP`, 
                data:DATA[w].SBHP, 
                borderColor: baseColor,
                borderWidth:3,
                tension:0.3
            },
            { 
                label:`${w} - FBHP`, 
                data:DATA[w].FBHP, 
                borderColor: baseColor,
                borderDash:[6, 4],
                borderWidth:2,
                tension:0.3
            }
        );
    });

    Chart.defaults.color = 'rgba(255, 255, 255, 0.7)';
    Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.15)';

    chart = new Chart(document.getElementById("wellChart"),{
        type:"line",
        data:{ labels, datasets },
        options:{
            responsive:true,
            interaction:{mode:"index", intersect:false},
            scales:{
                x:{ 
                    grid: { color: 'rgba(255,255,255,0.08)' },
                    title:{ display:true, text:"Date", color: '#00f5ff' }
                },
                y:{ 
                    grid: { color: 'rgba(255,255,255,0.08)' },
                    title:{ display:true, text:"Pressure (Kg/cm²)", color: '#00f5ff' }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        font: { family: 'Outfit' }
                    }
                }
            }
        }
    });
}
</script>

</body>
</html>