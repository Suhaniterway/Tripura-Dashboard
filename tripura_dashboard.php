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
$user = $_SESSION['user'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ONGC Asset Dashboard - Real-time production telemetry and performance metrics">
    <title>Asset Dashboard - ONGC</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="top-nav">
    <span>Asset Dashboard</span>
    <div class="nav-links">
        <a href="change_password.php">Change Password</a>
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="tabs-row">
    <button class="active">📈 Production Performance</button>
    <button>🛢️ Drilling Activities</button>
    <button>⚙️ WOI Activities</button>
</div>

<div class="kpi-row">
    <div class="kpi-card card">
        <p>DPR Date</p>
        <h3><?= $daily['dates'][$last] ?></h3>
    </div>
    <div class="kpi-card card">
        <p>Production Rate</p>
        <h3><?= $daily['Total'][$last] ?> tpd</h3>
    </div>
    <div class="kpi-card card">
        <p>BE Asking Rate</p>
        <h3><?= $daily['BE'][$last] ?> tpd</h3>
    </div>
    <div class="kpi-card card">
        <p>KPI Asking Rate</p>
        <h3><?= $daily['KPI'][$last] ?> tpd</h3>
    </div>
</div>

<div class="dashboard-layout">
    <div class="chart-section card" style="height:360px; position:relative; display:flex; flex-direction:column; padding:12px 16px; gap:8px;">
        <canvas id="prodChart" style="flex:1; min-height:0;"></canvas>
        <div class="dome-buttons" id="domeSelect" style="flex-shrink:0;"></div>
    </div>

    <div class="side-panel card dpr-panel">
        <h3>DPR Analysis</h3>
        <button class="active" onclick="switchData('Daily',this)">Daily</button>
        <button onclick="switchData('Weekly',this)">Weekly</button>
        <button onclick="switchData('Monthly',this)">Monthly</button>
        <button onclick="switchData('Yearly',this)">Yearly</button>
    </div>
</div>

<script>
const DATA = <?= json_encode($period) ?>;

const DOMES={
    AGD:'Agartala Dome',
    BMR:'Baramura Dome',
    KBN:'Kunjaban Dome',
    RKA:'Rokhia Dome',
    SNM:'Sonamura Dome',
    TNA:'Tichna Dome',
    GLA:'Gojalia Dome'
};

const COLORS={
    AGD:'#00f0ff',   // Neon Cyan
    BMR:'#ff007f',   // Neon Pink
    KBN:'#39ff14',   // Neon Green
    RKA:'#ff5e00',   // Neon Orange
    SNM:'#d000ff',   // Electric Purple
    TNA:'#ffff00',   // Neon Yellow
    GLA:'#00ffcc',   // Electric Mint
    Total:'#ffcf00'  // Amber/Gold
};

let currentPeriod='Daily';

// Customize Chart defaults for cyber-dark background
Chart.defaults.color = 'rgba(255, 255, 255, 0.7)';
Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.15)';

const chart=new Chart(document.getElementById('prodChart'),{
    type:'line',
    data:{labels:[],datasets:[]},
    options:{
        responsive:true,
        maintainAspectRatio:false,
        scales:{
            x:{
                grid: {
                    color: 'rgba(255, 255, 255, 0.08)'
                },
                title:{
                    display:true,
                    text:'GCS WISE DAILY PRODUCTION CHART',
                    font:{size:14,weight:'bold'},
                    color: '#00f5ff'
                }
            },
            y:{
                grid: {
                    color: 'rgba(255, 255, 255, 0.08)'
                }
            }
        },
        plugins: {
            legend: {
                labels: {
                    color: '#fff',
                    font: {
                        family: 'Outfit'
                    }
                }
            }
        }
    }
});

const domeWrap=document.getElementById('domeSelect');

['Tripura Asset','All Fields',...Object.keys(DOMES)].forEach(d=>{
    const b=document.createElement('button');
    b.textContent=DOMES[d]??d;
    b.onclick=()=>selectDome(d,b);
    domeWrap.appendChild(b);
});

if(domeWrap.firstChild) {
    domeWrap.firstChild.classList.add('active');
    selectDome('Tripura Asset',domeWrap.firstChild);
}

function selectDome(name,btn){
    document.querySelectorAll('.dome-buttons button').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');

    chart.data.labels=DATA[currentPeriod].dates;
    chart.data.datasets=[];

    if(name==='All Fields'){
        Object.keys(DOMES).forEach(d=>{
            chart.data.datasets.push({
                label:DOMES[d],
                data:DATA[currentPeriod][d],
                borderColor:COLORS[d],
                borderWidth:2,
                tension:.3
            });
        });
    }else{
        const key=name==='Tripura Asset'?'Total':name;
        chart.data.datasets=[{
            label:DOMES[key]??'Tripura Asset',
            data:DATA[currentPeriod][key],
            borderColor:COLORS[key],
            borderWidth:3,
            tension:.3,
            fill: true,
            backgroundColor: COLORS[key] + '22' // adding alpha for fill
        }];
    }
    chart.update();
}

function switchData(p,el){
    currentPeriod=p;
    document.querySelectorAll('.dpr-panel button').forEach(b=>b.classList.remove('active'));
    el.classList.add('active');
    const a=document.querySelector('.dome-buttons button.active');
    if(a) {
        selectDome(a.textContent === 'Tripura Asset' ? 'Tripura Asset' : (a.textContent === 'All Fields' ? 'All Fields' : Object.keys(DOMES).find(key => DOMES[key] === a.textContent)), a);
    }
}
</script>

</body>
</html>
