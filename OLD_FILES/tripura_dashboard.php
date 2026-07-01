<?php
session_start();

/* ===== CSV UPLOAD HANDLER ===== */
if(isset($_POST['upload_production']) && isset($_FILES['production_csv'])){
    move_uploaded_file($_FILES['production_csv']['tmp_name'], "data/production.csv");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

/* ===== READ CSV ===== */
$daily = [
    'dates'=>[],
    'AGD'=>[], 'BMR'=>[], 'KBN'=>[], 'RKA'=>[],
    'SNM'=>[], 'TNA'=>[], 'GLA'=>[],
    'Total'=>[],
    'BE'=>[],
    'KPI'=>[]
];

if (($h = fopen("data/test_dashboard.xlsx", "r")) !== false) {
    fgetcsv($h);
    while (($r = fgetcsv($h)) !== false) {
        $dt = DateTime::createFromFormat('d-M-y', $r[0]);
        if(!$dt) continue;

        $daily['dates'][] = $dt->format('d-M-y');
        $daily['AGD'][]   = (float)$r[1];
        $daily['BMR'][]   = (float)$r[2];
        $daily['KBN'][]   = (float)$r[3];
        $daily['RKA'][]   = (float)$r[4];
        $daily['SNM'][]   = (float)$r[5];
        $daily['TNA'][]   = (float)$r[6];
        $daily['GLA'][]   = (float)$r[7];
        $daily['Total'][] = (float)$r[8];
        $daily['BE'][]    = $r[9] ?? 0;
        $daily['KPI'][]   = $r[10] ?? 0;
    }
    fclose($h);
}

/* ===== AGGREGATION ===== */
function aggregate($dates,$values,$mode){
    $bucket=[]; $outD=[]; $outV=[];
    foreach($dates as $i=>$d){
        $dt = DateTime::createFromFormat('d-M-y',$d);
        if($mode=='weekly') $k=$dt->format('o-W');
        if($mode=='monthly')$k=$dt->format('Y-m');
        if($mode=='yearly') $k=$dt->format('Y');

        if(!isset($bucket[$k])) $bucket[$k]=['s'=>0,'c'=>0,'d'=>$dt];
        $bucket[$k]['s']+=$values[$i];
        $bucket[$k]['c']++;
    }
    foreach($bucket as $b){
        $outV[]=round($b['s']/$b['c'],3);
        if($mode=='weekly')  $outD[]="Week ".$b['d']->format('W-Y');
        if($mode=='monthly') $outD[]=$b['d']->format('M-Y');
        if($mode=='yearly')  $outD[]=$b['d']->format('Y');
    }
    return [$outD,$outV];
}

/* ===== PERIOD DATA ===== */
$period=[];
$period['Daily']['dates']=$daily['dates'];
foreach(['AGD','BMR','KBN','RKA','SNM','TNA','GLA','Total'] as $w){
    $period['Daily'][$w]=$daily[$w];
}
foreach(['weekly'=>'Weekly','monthly'=>'Monthly','yearly'=>'Yearly'] as $k=>$name){
    foreach(['AGD','BMR','KBN','RKA','SNM','TNA','GLA','Total'] as $w){
        [$d,$v]=aggregate($daily['dates'],$daily[$w],$k);
        $period[$name]['dates']=$d;
        $period[$name][$w]=$v;
    }
}

$last = count($daily['dates'])-1;
?>

<!DOCTYPE html>
<html>
<head>
<title>Asset Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* ===== ORIGINAL STYLES (UNCHANGED) ===== */
.kpi-wrap{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin:15px 0}
.kpi{border-radius:14px;padding:18px;text-align:center;font-weight:600}
.main{display:grid;grid-template-columns:1fr 260px;gap:25px}
.side{background:linear-gradient(180deg,#7b5ca7,#4b3a7a);border-radius:18px;padding:22px;color:#fff}

.chart-wrap{width:100%;height:70vh}
canvas{width:100%!important;height:100%!important}

.dome-select{margin-top:12px;display:flex;gap:10px;flex-wrap:wrap}
.dome-select button{padding:6px 14px;border-radius:20px;border:none;font-weight:600;cursor:pointer}
.dome-select button.active{outline:3px solid #000}

.kpi.pink{background:#e8c6e8}
.kpi.green{background:#cde8c9}
.kpi.orange{background:#f4d4a3}
.kpi.red{background:#f1b0b0}

.tabs{display:flex;gap:15px;margin:10px 0 15px}
.tabs button{padding:8px 18px;border-radius:20px;border:none;font-weight:600;cursor:pointer}
.tabs button.active{background:#3d2c63;color:#fff}

.dpr-panel button{
    display:block;width:100%;margin:6px 0;padding:8px;
    border-radius:12px;border:none;font-weight:600;cursor:pointer
}
.dpr-panel button.active{background:#fff;color:#3d2c63}

.panel{display:none}
.panel.active{display:block}
.placeholder{
    height:60vh;
    border-radius:16px;
    background:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    color:#555;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
}

.top-actions{
    position:absolute;
    top:15px;
    right:20px;
    display:flex;
    gap:12px;
}
.top-actions a{
    padding:8px 16px;
    background:#3d2c63;
    color:#fff;
    text-decoration:none;
    border-radius:20px;
    font-weight:600;
}
.top-actions a.logout{background:#b33a3a}
/* ===== TOP HEADER (RFS DIARY STYLE) ===== */
.top-header{
    height:64px;
    background:linear-gradient(90deg,#0f172a,#020617);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 28px;
    box-shadow:0 4px 14px rgba(0,0,0,0.35);
}

.header-title{
    font-size:22px;
    font-weight:700;
    letter-spacing:0.4px;
}

.header-actions{
    display:flex;
    gap:22px;
}

.header-actions a{
    color:#fff;
    text-decoration:none;
    font-size:16px;
    font-weight:600;
}

.header-actions a.logout{
    color:#ffb4b4;
}

.header-actions a:hover{
    text-decoration:underline;
}

</style>
</head>

<body>

<!-- TOP HEADER PANEL -->
<div class="top-header">
    <div class="header-title">Tripura Dashboard</div>
    <div class="header-actions">
        <a href="index.php">Home</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>


<div class="tabs">
    <button class="active" onclick="showPanel('prod',this)">Production Performance</button>
    <button onclick="showPanel('drill',this)">Drilling Activities</button>
    <button onclick="showPanel('woi',this)">WOI Activities</button>
</div>

<div class="kpi-wrap">
    <div class="kpi pink"><?= $daily['dates'][$last] ?><br><small>DPR Date</small></div>
    <div class="kpi green"><?= $daily['Total'][$last] ?> tpd<br><small>Production Rate</small></div>
    <div class="kpi orange"><?= $daily['BE'][$last] ?> tpd<br><small>BE Asking Rate</small></div>
    <div class="kpi red"><?= $daily['KPI'][$last] ?> tpd<br><small>KPI Asking Rate</small></div>
</div>

<div id="prod" class="panel active">
<div class="main">
    <div class="chart-wrap">
        <canvas id="prodChart"></canvas>
        <div class="dome-select" id="domeSelect"></div>
    </div>

    <div class="side dpr-panel">
        <h4>DPR Analysis</h4>
        <button class="active" onclick="switchData('Daily',this)">Daily</button>
        <button onclick="switchData('Weekly',this)">Weekly</button>
        <button onclick="switchData('Monthly',this)">Monthly</button>
        <button onclick="switchData('Yearly',this)">Yearly</button>
    </div>
</div>
</div>

<div id="drill" class="panel">
    <div class="placeholder">Drilling Activities Dashboard</div>
</div>

<div id="woi" class="panel">
    <div class="placeholder">WOI Activities Dashboard</div>
</div>

<script>
const DATA = <?= json_encode($period) ?>;
const domes = ['AGD','BMR','KBN','RKA','SNM','TNA','GLA'];
let currentPeriod='Daily';

const COLORS={
    AGD:'#1f77b4',BMR:'#ff7f0e',KBN:'#2ca02c',
    RKA:'#d62728',SNM:'#9467bd',TNA:'#8c564b',
    GLA:'#e377c2',Total:'#0b2a4a'
};

const ctx=document.getElementById('prodChart');
let chart=new Chart(ctx,{
    type:'line',
    data:{labels:[],datasets:[]},
    options:{
        responsive:true,
        maintainAspectRatio:false,
        scales:{
            y:{
                title:{
                    display:true,
                    text:'Production (MMSCM)',
                    font:{
                        size:14,
                        weight:'bold'
                    }
                }
            }
        }
    }
});

const domeWrap=document.getElementById('domeSelect');
['Tripura Asset','All Domes',...domes].forEach(d=>{
    const b=document.createElement('button');
    b.textContent=d;
    b.onclick=()=>selectDome(d,b);
    domeWrap.appendChild(b);
});
domeWrap.firstChild.classList.add('active');
selectDome('Tripura Asset',domeWrap.firstChild);

function selectDome(name,btn){
    document.querySelectorAll('.dome-select button').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');

    chart.data.labels = DATA[currentPeriod].dates;
    chart.data.datasets = [];

    if(name === 'All Domes'){
        domes.forEach(d=>{
            chart.data.datasets.push({
                label:d,
                data:DATA[currentPeriod][d],
                borderColor:COLORS[d],
                borderWidth:2,
                tension:.3
            });
        });
    } else {
        const key = name==='Tripura Asset'?'Total':name;
        chart.data.datasets=[{
            label:name,
            data:DATA[currentPeriod][key],
            borderColor:COLORS[key],
            borderWidth:3,
            tension:.3
        }];
    }
    chart.update();
}

function switchData(p,el){
    currentPeriod=p;
    document.querySelectorAll('.dpr-panel button').forEach(b=>b.classList.remove('active'));
    el.classList.add('active');
    const a=document.querySelector('.dome-select button.active');
    selectDome(a.textContent,a);
}

function showPanel(id,btn){
    document.querySelectorAll('.panel').forEach(p=>p.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    document.querySelectorAll('.tabs button').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
}
</script>

</body>
</html>
