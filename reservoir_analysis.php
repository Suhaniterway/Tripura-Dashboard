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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sandwise reservoir pressure analysis with SBHP/FBHP trend charts">
    <title>Reservoir Analysis - ONGC</title>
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
            margin: 20px auto 50px;
            padding: 28px;
            display: none;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="top-nav">
    <span>Reservoir Analysis</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- SELECTION -->
<div class="container selector-box">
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
<div class="container graph-box" id="graphBox">
    <canvas id="sandChart" height="120"></canvas>
</div>

<script>
const DATA = <?= json_encode($data) ?>;

const NEON_COLORS = [
    '#00f5ff','#ff8f00','#00ff87','#a855f7','#f472b6',
    '#facc15','#3b82f6','#ef4444','#10b981','#fb923c'
];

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

Chart.defaults.color = 'rgba(255,255,255,0.7)';
Chart.defaults.borderColor = 'rgba(255,255,255,0.1)';

const ctx=document.getElementById("sandChart");
let chart=new Chart(ctx,{
    type:"line",
    data:{labels:[],datasets:[]},
    options:{
        responsive:true,
        interaction:{mode:'index',intersect:false},
        scales:{
            y:{ grid:{color:'rgba(255,255,255,0.08)'}, title:{display:true,text:"Pressure (Kg/cm²)"}},
            x:{ grid:{color:'rgba(255,255,255,0.08)'}, title:{display:true,text:"Date"}}
        },
        plugins:{
            legend:{labels:{font:{family:'Outfit'}}}
        }
    }
});

function updateChart(){
    if(!fieldSel.value || selected.length===0){
        alert("Please select Field and Sand");
        return;
    }

    graphBox.style.display="block";

    chart.data.labels=[];
    chart.data.datasets=[];

    selected.forEach((cb, i)=>{
        let dome=cb.dataset.dome;
        let sand=cb.value;
        let x=DATA[fieldSel.value][dome][sand];
        const col = NEON_COLORS[i % NEON_COLORS.length];

        chart.data.labels=x.dates;

        chart.data.datasets.push(
            {label:`${sand} - SBHP`, data:x.SBHP, borderColor: col, borderWidth:3, tension:0.3, fill:false},
            {label:`${sand} - FBHP`, data:x.FBHP, borderColor: col, borderDash:[6,4], borderWidth:2, tension:0.3, fill:false}
        );
    });
    chart.update();
}
</script>

</body>
</html>
