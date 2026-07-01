<?php
session_start();

/* ===== LOAD SANDWISE PRESSURE CSV ===== */
$csvFile = "C:/xampp/htdocs/ongc_asset/data/rfs_neww.csv";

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
<title>Sandwise Analysis</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>

<style>
body{
    margin:0;
    font-family:Segoe UI,Arial;
    background:#f1f5f9;
}

/* TOP BAR */
.top-bar{
    height:60px;
    background:linear-gradient(90deg,#0f172a,#020617);
    color:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 30px;
}

.top-title{font-size:22px;font-weight:600;}
.top-actions{display:flex;gap:22px;}
.nav-link{color:white;text-decoration:none;font-size:16px;font-weight:500;}
.nav-link:hover{text-decoration:underline;}

/* SELECTION PANEL */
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

.selector-group{display:flex;flex-direction:column;position:relative;}
.selector-group label{font-size:14px;margin-bottom:6px;}
select{width:240px;padding:10px;font-size:14px;}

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

.multi-options label{display:block;padding:8px 12px;cursor:pointer;font-size:14px;}
.multi-options label:hover{background:#f1f5f9;}

button{
    padding:12px 26px;
    font-size:14px;
    background:#2b4b66;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
button:hover{background:#1e3a52;}

/* GRAPH – HIDDEN INITIALLY */
.graph-box{
    display:none;
    width:90%;
    margin:20px auto 40px;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="top-bar">
    <div class="top-title">Reservoir Analysis</div>
    <div class="top-actions">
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
y:{title:{display:true,text:"Pressure (Kg/cm²)"}},
x:{title:{display:true,text:"Date"}}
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

selected.forEach(cb=>{
let dome=cb.dataset.dome;
let sand=cb.value;
let x=DATA[fieldSel.value][dome][sand];

chart.data.labels=x.dates;

chart.data.datasets.push(
{label:`${sand} - SBHP`,data:x.SBHP,borderWidth:3},
{label:`${sand} - FBHP`,data:x.FBHP,borderDash:[6,4],borderWidth:2}
);
});
chart.update();
}
</script>

</body>
</html>
