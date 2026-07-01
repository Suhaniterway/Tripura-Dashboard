<?php
require_once 'db.php';
$res = $mysqli->query("SELECT d.*, w.name as well_name FROM diaries d LEFT JOIN wells w ON d.well_id = w.id WHERE d.type='stimulation' ORDER BY entry_date DESC");
$rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Stimulation Diary</title><link rel="stylesheet" href="style.css"></head>
<body>
<a href="index.php" class="btn" style="margin:18px">← Back</a>
<div style="width:85%;margin:30px auto;background:rgba(0,0,0,0.35);padding:18px;border-radius:12px;color:#fff">
<h2>Well Stimulation Diary</h2>
<?php if(!$rows) echo "<p>No stimulation entries.</p>"; else { foreach($rows as $r){ ?>
    <div style="margin-bottom:14px">
        <strong><?=htmlspecialchars($r['title'])?></strong> - <?=htmlspecialchars($r['entry_date'])?> (<?=htmlspecialchars($r['well_name'])?>)
        <p><?=nl2br(htmlspecialchars($r['content']))?></p>
    </div>
<?php }} ?>
</div>
</body></html>
