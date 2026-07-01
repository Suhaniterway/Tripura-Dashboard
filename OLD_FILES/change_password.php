<?php
session_start();
include "db.php";

/* 🔐 BLOCK UNAUTHORISED ACCESS */
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

/* ==============================
   HANDLE FORM SUBMISSION
============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_SESSION['username'];
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    /* 🔎 VALIDATION */
    if ($new !== $confirm) {
        $error = "New passwords do not match";
    } else {

        $sql = "SELECT password FROM users WHERE username='$username'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        if ($row['password'] !== $old) {
            $error = "Current password is incorrect";
        } else {
            $update = "UPDATE users SET password='$new' WHERE username='$username'";
            mysqli_query($conn, $update);
            $success = "Password updated successfully";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.box{
    background:#fff;
    padding:30px;
    width:360px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,.3);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:10px;
    background:#0f172a;
    color:#fff;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#020617;
}

.msg{
    text-align:center;
    margin-bottom:15px;
    font-weight:bold;
}

.error{ color:red; }
.success{ color:green; }

a{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    font-weight:bold;
    color:#0f172a;
}
</style>
</head>

<body>

<div class="box">
    <h2>Change Password</h2>

    <?php if (!empty($error)) { ?>
        <div class="msg error"><?= $error ?></div>
    <?php } ?>

    <?php if (!empty($success)) { ?>
        <div class="msg success"><?= $success ?></div>
    <?php } ?>

    <form method="POST">
        <input type="password" name="old_password" placeholder="Current Password" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
        <button type="submit">Update Password</button>
    </form>

    <a href="index.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>
