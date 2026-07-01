<?php
session_start();

/* ===== LOAD PRESSURE CSV ===== */
$csvFile = "C:/xampp/htdocs/ongc_asset/data/rfs_neww.csv";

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
<html>
<head>
<title>Wellwise Analysis</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>

<style>
body{
    margin:0;
    font-family:Segoe UI,Arial;
    background:#f1f5f9;
}

/* TOP NAV BAR */
.top-bar{
    height:60px;
    background:linear-gradient(90deg,#0f172a,#020617);
    color:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 30px;
}

.top-title{
    font-size:22px;
    font-weight:600;
}

.top-actions{
    display:flex;
    gap:22px;
}

.nav-link{
    color:white;
    text-decoration:none;
    font-size:16px;
    font-weight:500;
}

.nav-link:hover{
    text-decoration:underline;
}

/* TOP SELECTION PANEL */
.selector-box{
    background:#ffffff;
    margin:40px auto 20px;
    width:90%;
    padding:30px 40px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    display:flex;
    gap:40px;
    align-items:flex-end;
}

.selector-group{
    display:flex;
    flex-direction:column;
    position:relative;
}

.selector-group label{
    font-size:14px;
    margin-bottom:6px;
}

select{
    width:240px;
    padding:10px;
    font-size:14px;
}

/* CUSTOM WELL DROPDOWN */
.multi-select{
    width:240px;
    padding:10px;
    font-size:14px;
    background:white;
    border:1px solid #999;
    border-radius:4px;
    cursor:pointer;
}

.multi-options{
    position:absolute;
    top:72px;
    width:240px;
    background:white;
    border:1px solid #999;
    border-radius:6px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    max-height:220px;
    overflow:auto;
    display:none;
    z-index:10;
}

.multi-options label{
    display:block;
    padding:8px 12px;
    cursor:pointer;
    font-size:14px;
}

.multi-options label:hover{
    background:#f1f5f9;
}

button{
    padding:12px 26px;
    font-size:14px;
    background:#2b4b66;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#1e3a52;
}

/* GRAPH PANEL */
.graph-box{
    width:90%;
    margin:20px auto 40px;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    display:none;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="top-bar">
    <div class="top-title">Wellwise Analysis</div>
    <div class="top-actions">
        <a href="index.php" class="nav-link">Home</a>
        <a href="logout.php" class="nav-link">Logout</a>
    </div>
</div>

<div class="selector-box">

    <!-- FIELD -->
    <div class="selector-group">
        <label>Field</label>
        <select id="fieldSelect">
            <option value="">Select Field</option>
            <?php foreach($fieldWells as $f=>$w): ?>
                <option value="<?= $f ?>"><?= $f ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- WELL -->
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

function loadGraph(){
    if(selectedWells.length === 0){
        alert("Please select at least one well");
        return;
    }

    document.getElementById("graphBox").style.display = "block";
    if(chart) chart.destroy();

    let datasets = [];
    let labels = DATA[selectedWells[0]].dates;

    selectedWells.forEach(w=>{
        datasets.push(
            { label:`${w} - SBHP`, data:DATA[w].SBHP, borderWidth:3 },
            { label:`${w} - FBHP`, data:DATA[w].FBHP, borderDash:[6,4], borderWidth:2 }
        );
    });

    chart = new Chart(document.getElementById("wellChart"),{
        type:"line",
        data:{ labels, datasets },
        options:{
            responsive:true,
            interaction:{mode:"index", intersect:false},
            scales:{
                x:{ title:{ display:true, text:"Date" }},
                y:{ title:{ display:true, text:"Pressure (Kg/cm²)" }}
            }
        }
    });
}
</script>

</body>
</html>
