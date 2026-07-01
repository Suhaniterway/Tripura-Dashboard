<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$assets = [
    "Total","Agartala Dome","Baramura","Gojalia","Konaban",
    "Kunjaban","Manikyanagar","Sonamura","Sundulbari","Tichna"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ONGC Tripura Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<style>
body{margin:0;font-family:Arial;background:#f2e6d9}
.container{width:96%;margin:auto;padding:20px}

.kpi-row{display:flex;gap:15px;margin-bottom:20px}
.kpi{flex:1;padding:15px;border-radius:12px;text-align:center;
box-shadow:0 6px 14px rgba(0,0,0,.2)}
.kpi1{background:#f8c8dc}
.kpi2{background:#cfe8b0}
.kpi3{background:#f6c28b}
.kpi4{background:#f59a9a}

.chart-box{
position:relative;
background:#f7efe6;
border-radius:18px;
padding:25px;
box-shadow:0 10px 25px rgba(0,0,0,.25)
}
#prodChart{width:100%!important;height:420px!important}

.asset-tabs{margin-top:15px;display:flex;flex-wrap:wrap;gap:8px}
.asset-tabs button{
border:none;padding:8px 16px;border-radius:20px;
background:#d9b5a6;cursor:pointer
}
.asset-tabs button.active{background:#3b0a2a;color:#fff}

.time-tabs{position:absolute;right:30px;top:25px}
.time-tabs button{
border:none;padding:6px 14px;border-radius:14px;
background:#6e3b6e;color:#fff;cursor:pointer;margin-left:5px
}
.time-tabs button.active{background:#000}
</style>
</head>

<body>

<div class="container">

<!-- KPI CARDS -->
<div class="kpi-row">
    <div class="kpi kpi1"><h2>8 Dec 25</h2><small>DPR Date</small></div>
    <div class="kpi kpi2"><h2>20 tpd</h2><small>Production Rate</small></div>
    <div class="kpi kpi3"><h2>18 tpd</h2><small>BE Asking Rate</small></div>
    <div class="kpi kpi4"><h2>22 tpd</h2><small>KPI Asking Rate</small></div>
</div>

<div class="chart-box">
    <div class="time-tabs">
        <button class="active" onclick="changeType('Daily',this)">Daily</button>
        <button onclick="changeType('Weekly',this)">Weekly</button>
        <button onclick="changeType('Monthly',this)">Monthly</button>
        <button onclick="changeType('Yearly',this)">Yearly</button>
    </div>
    <canvas id="prodChart"></canvas>
</div>

<div class="asset-tabs">
<?php foreach($assets as $i=>$a){ ?>
<button class="<?= $i==0?'active':'' ?>" onclick="changeAsset('<?= $a ?>',this)">
<?= $a ?>
</button>
<?php } ?>
</div>

</div>

<script>
let currentAsset = "Total";
let currentType  = "Daily";
let excelData = {};

// CHART
const chart = new Chart(document.getElementById('prodChart'),{
    type:'line',
    data:{
        labels:[],
        datasets:[{
            label:'Production',
            data:[],
            borderColor:'#3b0a2a',
            borderWidth:3,
            pointRadius:4,
            pointBackgroundColor:'#3b0a2a',
            tension:0.35
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        scales:{
            x:{type:'category'},
            y:{
                beginAtZero:false,
                ticks:{stepSize:0.1}
            }
        }
    }
});

// LOAD EXCEL
fetch('data/test_dashboard.xlsx')
.then(r=>r.arrayBuffer())
.then(buf=>{
    const wb = XLSX.read(buf,{type:'array'});
    const rows = XLSX.utils.sheet_to_json(
        wb.Sheets[wb.SheetNames[0]],
        {defval:''}
    );

    rows.forEach(r=>{
        const v = Number(r.Value);
        if(isNaN(v)) return;

        if(!excelData[r.Asset]) excelData[r.Asset]={};
        if(!excelData[r.Asset][r.Type])
            excelData[r.Asset][r.Type]=[];

        excelData[r.Asset][r.Type].push({
            date:String(r.Date),
            val:v
        });
    });

    updateChart();
});

// CONTROLS
function changeAsset(a,b){
    currentAsset=a;
    document.querySelectorAll('.asset-tabs button').forEach(x=>x.classList.remove('active'));
    b.classList.add('active');
    updateChart();
}
function changeType(t,b){
    currentType=t;
    document.querySelectorAll('.time-tabs button').forEach(x=>x.classList.remove('active'));
    b.classList.add('active');
    updateChart();
}

// UPDATE GRAPH
function updateChart(){
    if(!excelData[currentAsset] || !excelData[currentAsset][currentType]){
        chart.data.labels=[];
        chart.data.datasets[0].data=[];
        chart.update();
        return;
    }

    const sorted = excelData[currentAsset][currentType]
        .sort((a,b)=>new Date(a.date)-new Date(b.date));

    chart.data.labels = sorted.map(x=>x.date);
    chart.data.datasets[0].data = sorted.map(x=>x.val);
    chart.update();
}
</script>

</body>
</html>