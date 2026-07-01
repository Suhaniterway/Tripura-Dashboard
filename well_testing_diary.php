<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Well Testing Diary</title>

<!-- SheetJS -->
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>

<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<div class="top-nav">
    <span>Well Testing Diary</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container" style="padding: 24px; max-width: 1400px; margin: 30px auto;">
    <h3 style="margin-top: 0; margin-bottom: 24px; color: var(--secondary-light); text-align: center;">Well Testing Records Feed</h3>

    <div class="card">

        <!-- Loader -->
        <div id="loader">
            <div class="spinner"></div>
            <p>Loading Well Test Data...</p>
        </div>

        <!-- Table Wrapper -->
        <div class="table-wrapper" id="tableWrapper"></div>

        <div id="error" class="error"></div>

    </div>
</div>

<script>
fetch("data/well_test.xlsx")
.then(res => {
    if(!res.ok) throw new Error("Excel file not found");
    return res.arrayBuffer();
})
.then(data => {
    const workbook = XLSX.read(data, { type:"array" });
    const sheet = workbook.Sheets[workbook.SheetNames[0]];
    const rows = XLSX.utils.sheet_to_json(sheet, { header:1 });

    let html = "<table>";

    rows.forEach((row, i) => {
        html += "<tr>";
        row.forEach(cell => {
            html += i === 0
                ? `<th>${cell ?? ""}</th>`
                : `<td>${cell ?? ""}</td>`;
        });
        html += "</tr>";
    });

    html += "</table>";

    document.getElementById("tableWrapper").innerHTML = html;
    document.getElementById("loader").style.display = "none";
})
.catch(err => {
    document.getElementById("loader").style.display = "none";
    document.getElementById("error").innerText =
        "Error loading Well Test Excel file";
    console.error(err);
});
</script>

</body>
</html>
