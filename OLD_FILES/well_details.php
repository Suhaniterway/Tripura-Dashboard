<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Well Data Viewer</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#f3b28f,#cba1c8);
}

/* Page Title */
.page-title{
    padding:15px 20px;
    font-size:18px;
}

/* Accordion Container */
.accordion{
    width:95%;
    margin:10px auto 30px auto;
}

/* Accordion Header Bar */
.acc-header{
    background:#2c2236;
    color:#fff;
    padding:12px 16px;
    margin-bottom:8px;
    cursor:pointer;
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:15px;
}

/* Plus icon */
.acc-header span{
    font-size:20px;
    font-weight:bold;
}

/* Accordion Content */
.acc-content{
    display:none;
    background:#f9f9f9;
    padding:15px;
    border-left:4px solid #2c2236;
    margin-bottom:8px;
}
</style>
</head>

<body>

<div class="page-title">
    View Data in Separate Window
</div>

<div class="accordion">

    <div class="acc-header" onclick="toggleAcc(this)">
        Well Completion Data <span>+</span>
    </div>
    <div class="acc-content">Well completion related information goes here</div>

    <div class="acc-header" onclick="toggleAcc(this)">
        Test Data <span>+</span>
    </div>
    <div class="acc-content">Testing data goes here</div>

    <div class="acc-header" onclick="toggleAcc(this)">
        Reconciled Production Data <span>+</span>
    </div>
    <div class="acc-content">Production data goes here</div>

    <div class="acc-header" onclick="toggleAcc(this)">
        Well Stimulation Services Jobs <span>+</span>
    </div>
    <div class="acc-content">Stimulation job details</div>

    <div class="acc-header" onclick="toggleAcc(this)">
        Well Scrapping Jobs <span>+</span>
    </div>
    <div class="acc-content">Scrapping job details</div>

    <div class="acc-header" onclick="toggleAcc(this)">
        Workover Jobs <span>+</span>
    </div>
    <div class="acc-content">Workover job data</div>

    <div class="acc-header" onclick="toggleAcc(this)">
        Documents <span>+</span>
    </div>
    <div class="acc-content">PDFs, reports, files</div>

    <div class="acc-header" onclick="toggleAcc(this)">
        Logs <span>+</span>
    </div>
    <div class="acc-content">Well logs information</div>

    <div class="acc-header" onclick="toggleAcc(this)">
        Reservoir Studies <span>+</span>
    </div>
    <div class="acc-content">Reservoir study data</div>

    <div class="acc-header" onclick="toggleAcc(this)">
        Well Analysis <span>+</span>
    </div>
    <div class="acc-content">Analysis data</div>

</div>

<script>
function toggleAcc(header){
    let content = header.nextElementSibling;
    let icon = header.querySelector("span");

    if(content.style.display === "block"){
        content.style.display = "none";
        icon.innerText = "+";
    }else{
        content.style.display = "block";
        icon.innerText = "-";
    }
}
</script>

</body>
</html>
