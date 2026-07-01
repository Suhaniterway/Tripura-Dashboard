<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Well Testing Diary</title>

<!-- SheetJS -->
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:linear-gradient(135deg,#283048,#859398);
}

.container{
    padding:30px;
}

h1{
    color:#fff;
    text-align:center;
    margin-bottom:20px;
}

.card{
    background:#ffffff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.25);
    position:relative;
}

/* ===== ADDED: TOP NAV BUTTONS ===== */
.top-nav{
    position:fixed;
    top:15px;
    right:20px;
    display:flex;
    gap:15px;
    z-index:9999;
}

.top-nav a{
    text-decoration:none;
    padding:8px 16px;
    border-radius:6px;
    font-size:14px;
    font-weight:bold;
    color:#fff;
}

.top-nav .home-btn{
    background:#1e90ff;
}

.top-nav .logout-btn{
    background:#e53935;
}

.top-nav a:hover{
    opacity:0.85;
}

/* ===== Loader ===== */
#loader{
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    height:200px;
}

.spinner{
    width:40px;
    height:40px;
    border:4px solid #ccc;
    border-top:4px solid #34495e;
    border-radius:50%;
    animation:spin 1s linear infinite;
    margin-bottom:10px;
}

@keyframes spin{
    100%{transform:rotate(360deg);}
}

/* ===== Table Scroll Wrapper ===== */
.table-wrapper{
    width:100%;
    overflow-x:auto;
    overflow-y:auto;
    max-height:600px;
    border-radius:10px;
}

/* ===== Table ===== */
table{
    border-collapse:collapse;
    min-width:1800px;
}

th, td{
    border:1px solid #ddd;
    padding:8px 10px;
    text-align:center;
    font-size:13px;
    white-space:nowrap;
}

/* Sticky Header */
th{
    background:#34495e;
    color:#fff;
    position:sticky;
    top:0;
    z-index:2;
}

.error{
    color:red;
    text-align:center;
    margin-top:15px;
    font-weight:bold;
}
</style>
<style>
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

<!-- ===== ADDED: HOME & LOGOUT ===== -->
<div class="top-header">
    <div class="header-title">Well Testing Diary</div>
    <div class="header-actions">
        <a href="index.php">Home</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="container">
    <h1>Well Testing Diary</h1>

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
