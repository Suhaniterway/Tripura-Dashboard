<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="View full logs and completion test history for specific fields and wells in the Tripura Asset">
    <title>Wellwise Data History - ONGC</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<div class="top-nav">
    <span>Wellwise Data History</span>
    <div class="nav-links">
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
