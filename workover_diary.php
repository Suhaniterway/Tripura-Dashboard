<?php
session_start();
require_once 'db.php';

/* =============================
   FETCH WORKOVER DIARY ENTRIES
============================= */

$sql = "
    SELECT title, content, entry_date
    FROM diaries
    WHERE type = 'workover'
    ORDER BY entry_date DESC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="View workover telemetry entries and maintenance diaries for the Tripura Asset">
    <title>Workover Diary - ONGC</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<div class="top-nav">
    <span>Workover Diary</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container" style="padding: 24px; max-width: 1200px; margin: 30px auto;">
    <h3 style="margin-top: 0; margin-bottom: 24px; color: var(--secondary-light);">Workover Entries Feed</h3>

    <?php if (mysqli_num_rows($result) == 0) { ?>
        <p>No workover entries found.</p>
    <?php } else { 
        while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="entry">
                <strong><?= htmlspecialchars($row['title']) ?></strong>
                <small>Date: <?= htmlspecialchars($row['entry_date']) ?></small>
                <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
            </div>
    <?php } } ?>
</div>

</body>
</html>
