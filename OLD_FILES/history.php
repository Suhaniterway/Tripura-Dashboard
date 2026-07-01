<!DOCTYPE html>
<html>
<head>
    <title>Wellwise Data History</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>

<div class="container">
    <h2>View Data in Separate Window</h2>

    <a href="export_wellwise_excel.php" class="export-btn">Export Excel</a>

    <?php
    $sections = [
        "Well Completion Data",
        "Test Data",
        "Reconciled Production Data",
        "Well Stimulation Services Jobs",
        "Well Scrapping Jobs",
        "Workover Jobs",
        "Documents",
        "Logs",
        "Reservoir Studies",
        "Well Analysis"
    ];

    foreach ($sections as $sec) {
        echo "
        <div class='accordion'>
            <div class='accordion-header' onclick=\"toggleData('$sec', this)\">
                $sec <span>+</span>
            </div>
            <div class='accordion-body'></div>
        </div>";
    }
    ?>
</div>

<script src="script.js"></script>
</body>
</html>