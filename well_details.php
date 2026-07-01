<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="View individual well records, logs, and completion datasets">
    <title>Well Data Viewer - ONGC</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="top-nav">
    <span>Well Data Viewer</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container" style="padding: 24px; max-width: 1200px; margin: 30px auto;">
    <div class="page-title" style="margin-bottom: 24px; font-weight: 600; color: var(--secondary-light); font-size: 1.2rem;">
        Terminal Viewport: Well Record Subsections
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
