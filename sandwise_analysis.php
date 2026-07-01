<?php
session_start();

/* ===== LOAD SANDWISE PRESSURE CSV ===== */
$csvFile = "./data/rfs_neww.csv";

$data = [];

if (($h = fopen($csvFile, "r")) !== false) {
    fgetcsv($h);
    while (($r = fgetcsv($h)) !== false) {

        $field = trim($r[0]);
        $dome  = trim($r[1]);
        $sand  = trim($r[2]);
        $date  = trim($r[6]);
        $sbhp  = (float)$r[8];
        $fbhp  = (float)$r[9];

        if ($field === '' || $dome === '' || $sand === '' || $date === '') continue;
        if ($sbhp == 0 && $fbhp == 0) continue;

        if (!isset($data[$field][$dome][$sand])) {
            $data[$field][$dome][$sand] = [
                'dates' => [],
                'SBHP'  => [],
                'FBHP'  => []
            ];
        }

        $data[$field][$dome][$sand]['dates'][] = $date;
        $data[$field][$dome][$sand]['SBHP'][]  = $sbhp;
        $data[$field][$dome][$sand]['FBHP'][]  = $fbhp;
    }
    fclose($h);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sandwise reservoir pressure performance telemetry and comparisons">
    <title>Sandwise Analysis - ONGC</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<div class="top-nav">
    <span>Sandwise Reservoir Analysis</span>
    <div class="nav-links">
        <a href="index.php" class="nav-link">Home</a>
        <a href="logout.php" class="nav-link">Logout</a>
    </div>
</div>

<!-- SELECTION -->
<div class="selector-box">
    <div class="selector-group">
        <label>Field</label>
        <select id="fieldSelect">
            <option value="">Select Field</option>
            <?php foreach($data as $field => $v): ?>
                <option value="<?= $field ?>"><?= $field ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="selector-group">
        <label>Sand</label>
        <div class="multi-select" id="sandBox">Select Sand</div>
        <div class="multi-options" id="sandOptions"></div>
    </div>

    <button onclick="updateChart()">Proceed</button>
</div>

<!-- GRAPH -->
<div class="graph-box" id="graphBox">
    <canvas id="sandChart" height="120"></canvas>
</div>

<script>
const DATA = <?= json_encode($data) ?>;

const fieldSel = document.getElementById("fieldSelect");
const sandBox  = document.getElementById("sandBox");
const options  = document.getElementById("sandOptions");
const graphBox = document.getElementById("graphBox");

let selected = [];

fieldSel.onchange = ()=>{
    options.innerHTML="";
    selected=[];
    sandBox.textContent="Select Sand";

    if(!fieldSel.value) return;

    Object.entries(DATA[fieldSel.value]).forEach(([dome,sands])=>{
        Object.keys(sands).forEach(s=>{
            const lbl=document.createElement("label");
            lbl.innerHTML=`<input type="checkbox" data-dome="${dome}" value="${s}"> ${dome} - ${s}`;
            options.appendChild(lbl);
        });
    });
};

sandBox.onclick=()=>options.style.display=
    options.style.display==="block"?"none":"block";

options.onclick=e=>{
    if(e.target.tagName==="INPUT"){
        selected=[...options.querySelectorAll("input:checked")];
        sandBox.textContent=selected.length
            ? selected.map(i=>i.value).join(", ")
            : "Select Sand";
    }
};

document.addEventListener("click",e=>{
    if(!e.target.closest(".selector-group")) options.style.display="none";
});

const ctx=document.getElementById("sandChart");
let chart=new Chart(ctx,{
type:"line",
data:{labels:[],datasets:[]},
options:{
responsive:true,
interaction:{mode:'index',intersect:false},
scales:{
y:{
    grid: { color: 'rgba(255,255,255,0.08)' },
    title:{display:true,text:"Pressure (Kg/cm²)", color:'#00f5ff'}
},
x:{
    grid: { color: 'rgba(255,255,255,0.08)' },
    title:{display:true,text:"Date", color:'#00f5ff'}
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

const colors = ['#ff8f00', '#00f5ff', '#00ff87', '#ff3366', '#d000ff', '#ffff00'];

function updateChart(){
if(!fieldSel.value || selected.length===0){
    alert("Please select Field and Sand");
    return;
}

graphBox.style.display="block";

chart.data.labels=[];
chart.data.datasets=[];

Chart.defaults.color = 'rgba(255, 255, 255, 0.7)';
Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.15)';

selected.forEach((cb, idx)=>{
    let dome=cb.dataset.dome;
    let sand=cb.value;
    let x=DATA[fieldSel.value][dome][sand];
    const baseColor = colors[idx % colors.length];

    chart.data.labels=x.dates;

    chart.data.datasets.push(
        {
            label:`${sand} - SBHP`,
            data:x.SBHP,
            borderColor: baseColor,
            borderWidth:3,
            tension: 0.3
        },
        {
            label:`${sand} - FBHP`,
            data:x.FBHP,
            borderColor: baseColor,
            borderDash:[6,4],
            borderWidth:2,
            tension: 0.3
        }
    );
});
chart.update();
}
</script>

</body>
</html>
