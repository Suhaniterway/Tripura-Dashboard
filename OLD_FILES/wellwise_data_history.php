<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Wellwise Data History</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#eef2f5;
}

/* HEADER */
.header{
    background:#2f4b63;
    color:#fff;
    padding:14px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header-left{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:18px;
    font-weight:bold;
}

.header-right a{
    color:#fff;
    margin-left:20px;
    text-decoration:none;
    font-size:14px;
}

/* MAIN CARD */
.container{
    width:85%;
    margin:30px auto;
    background:#fff;
    padding:30px;
    border-radius:8px;
    box-shadow:0 4px 12px rgba(0,0,0,0.12);
}

/* FILTER BAR */
.filter-bar{
    display:flex;
    gap:25px;
    align-items:flex-end;
    margin-bottom:30px;
}

.filter-group{
    display:flex;
    flex-direction:column;
    font-size:14px;
}

select{
    padding:7px 10px;
    width:200px;
}

.proceed-btn{
    background:#2f4b63;
    color:#fff;
    border:none;
    padding:9px 22px;
    border-radius:4px;
    cursor:pointer;
}

/* ACCORDION */
.accordion{
    display:none;
    margin-top:20px;
}

.acc-item{
    background:#2f4b63;
    color:#fff;
    padding:14px 18px;
    border-radius:5px;
    margin-bottom:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    cursor:pointer;
    font-size:14px;
}

.acc-item:hover{
    background:#274255;
}

.plus{
    font-size:20px;
    font-weight:bold;
}

/* CONTENT */
.acc-content{
    display:none;
    background:#f4f6f8;
    padding:15px;
    border-radius:5px;
    margin:-5px 0 15px 0;
    font-size:13px;
    color:#333;
}

/* FOOTER */
.footer{
    text-align:center;
    margin-top:35px;
    font-size:13px;
    color:#444;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="header-left">
        <span>Wellwise Data History</span>
    </div>
    <div class="header-right">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="container">

    <!-- FILTER -->
    <div class="filter-bar">
        <div class="filter-group">
            <label>Field</label>
            <select id="field" onchange="updateWells()">
                <option value="">Select Field</option>
                <option>Agartala Dome</option>
                <option>Baramura</option>
                <option>Konaban</option>
                <option>Manikyanagar</option>
                <option>Sonamora</option>
                <option>Sundulbari</option>
                <option>Gojalia</option>
                <option>Kunjaban</option>
                <option>Tichna</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Well</label>
            <select id="well">
                <option value="">Select Well</option>
            </select>
        </div>

        <button class="proceed-btn" onclick="loadData()">Proceed</button>
    </div>

    <!-- ACCORDION -->
    <div class="accordion" id="accordion">

        <div class="acc-item" onclick="toggle(this)">
            Well Completion Data <span class="plus">+</span>
        </div>
        <div class="acc-content">Completion related records will be shown here.</div>

        <div class="acc-item" onclick="toggle(this)">
            Well Test Data <span class="plus">+</span>
        </div>
        <div class="acc-content">Well testing details will be shown here.</div>

        <div class="acc-item" onclick="toggle(this)">
            Reconciled Production Data <span class="plus">+</span>
        </div>
        <div class="acc-content">Production reconciliation data.</div>

        <div class="acc-item" onclick="toggle(this)">
            Well Stimulation Services Jobs <span class="plus">+</span>
        </div>
        <div class="acc-content">Stimulation job records.</div>

        <div class="acc-item" onclick="toggle(this)">
            Well Scrapping Jobs <span class="plus">+</span>
        </div>
        <div class="acc-content">Scrapping job history.</div>

        <div class="acc-item" onclick="toggle(this)">
            Workover Jobs <span class="plus">+</span>
        </div>
        <div class="acc-content">Workover job details.</div>

        <div class="acc-item" onclick="toggle(this)">
            Documents <span class="plus">+</span>
        </div>
        <div class="acc-content">Uploaded documents.</div>

        <div class="acc-item" onclick="toggle(this)">
            Logs <span class="plus">+</span>
        </div>
        <div class="acc-content">Well logs data.</div>

    </div>

</div>

<div class="footer">
    © 2025 Oil & Natural Gas Corporation
</div>

<script>
/* 🔹 FIELD → WELL MAPPING */
const fieldWells = {
    "Agartala Dome": ["AD1","AD2","AD3","AD4","AD5","AD6","AD7","AD8","AD9","AD10"],
    "Baramura": ["BR1","BR2","BR3","BR4","BR5"],
    "Konaban": ["KN1","KN2","KN3","KN4"],
    "Manikyanagar": ["MN1","MN2","MN3","MN4","MN5"],
    "Sonamora": ["SN1","SN2","SN3"],
    "Sundulbari": ["SD1","SD2","SD3","SD4"],
    "Gojalia": ["GJ1","GJ2","GJ3"],
    "Kunjaban": ["KJ1","KJ2","KJ3","KJ4"],
    "Tichna": ["TC1","TC2"]
};

function updateWells(){
    const field = document.getElementById("field").value;
    const wellSelect = document.getElementById("well");

    wellSelect.innerHTML = '<option value="">Select Well</option>';

    if(fieldWells[field]){
        fieldWells[field].forEach(well=>{
            const opt = document.createElement("option");
            opt.textContent = well;
            wellSelect.appendChild(opt);
        });
    }
}

function loadData(){
    const field = document.getElementById("field").value;
    const well = document.getElementById("well").value;

    if(field === "" || well === ""){
        alert("Please select both Field and Well");
        return;
    }

    document.getElementById("accordion").style.display = "block";
}

function toggle(element){
    const content = element.nextElementSibling;
    const sign = element.querySelector(".plus");

    if(content.style.display === "block"){
        content.style.display = "none";
        sign.textContent = "+";
    } else {
        content.style.display = "block";
        sign.textContent = "−";
    }
}
</script>

</body>
</html>
