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
    <meta name="description" content="Wellwise production pressure analysis with SBHP/FBHP trend charts">
    <title>Production Analysis - ONGC</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        .selector-box {
            margin: 36px auto 20px;
            max-width: 1200px;
            padding: 28px 36px;
            display: flex;
            gap: 32px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .selector-group {
            display: flex;
            flex-direction: column;
            position: relative;
            gap: 8px;
        }
        .selector-group label {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
        }
        .multi-select {
            width: 220px;
            padding: 10px 14px;
            font-size: 0.9rem;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(0,245,255,0.25);
            border-radius: 8px;
            cursor: pointer;
            color: #e2e8f0;
            transition: border-color 0.2s;
        }
        .multi-select:hover {
            border-color: rgba(0,245,255,0.5);
        }
        .multi-options {
            position: absolute;
            top: 72px;
            width: 240px;
            background: #1a2332;
            border: 1px solid rgba(0,245,255,0.25);
            border-radius: 10px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.5);
            max-height: 240px;
            overflow-y: auto;
            display: none;
            z-index: 100;
        }
        .multi-options label {
            display: block;
            padding: 9px 14px;
            cursor: pointer;
            font-size: 0.88rem;
            color: #cbd5e1;
            transition: background 0.15s;
        }
        .multi-options label:hover {
            background: rgba(0,245,255,0.08);
        }
        .graph-box {
            max-width: 1200px;
            margin: 10px auto 24px;
            padding: 14px 20px;
            display: none;
        }
        .graph-box canvas {
            max-height: 280px;
        }
    </style>
</head>

<body>

<div class="top-nav">
    <span>Production Analysis</span>
    <div class="nav-links">
        <a href="change_password.php">Change Password</a>
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container selector-box">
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

<div class="container graph-box" id="graphBox">
    <canvas id="wellChart" height="60"></canvas>
</div>

<script>
const FIELD_WELLS = <?= json_encode($fieldWells) ?>;
const DATA = <?= json_encode($pressureData) ?>;

const NEON_COLORS = [
    '#00f5ff','#ff8f00','#00ff87','#a855f7','#f472b6',
    '#facc15','#3b82f6','#ef4444','#10b981','#fb923c'
];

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

function loadGraph(){
    if(selectedWells.length === 0){
        alert("Please select at least one well");
        return;
    }

    Chart.defaults.color = 'rgba(255,255,255,0.7)';
    Chart.defaults.borderColor = 'rgba(255,255,255,0.1)';

    document.getElementById("graphBox").style.display = "block";
    if(chart) chart.destroy();

    let datasets = [];
    let labels = DATA[selectedWells[0]].dates;

    selectedWells.forEach((w, i) => {
        const col = NEON_COLORS[i % NEON_COLORS.length];
        datasets.push(
            { label:`${w} SBHP`, data:DATA[w].SBHP, borderColor: col, borderWidth: 3, tension: 0.3, fill: false },
            { label:`${w} FBHP`, data:DATA[w].FBHP, borderColor: col, borderWidth: 2, borderDash:[6,4], tension: 0.3, fill: false }
        );
    });

    chart = new Chart(document.getElementById("wellChart"),{
        type:"line",
        data:{ labels, datasets },
        options:{
            responsive:true,
            maintainAspectRatio:true,
            interaction:{mode:"index", intersect:false},
            scales:{
                x:{ grid:{color:'rgba(255,255,255,0.08)'}, title:{ display:true, text:"Date" }, ticks:{ maxTicksLimit:10 }},
                y:{ grid:{color:'rgba(255,255,255,0.08)'}, title:{ display:true, text:"Pressure (Kg/cm²)" }}
            },
            plugins:{
                legend: { labels:{ font:{family:'Outfit'}, boxWidth:12, padding:10 } }
            }
        }
    });
}
</script>

</body>
</html>