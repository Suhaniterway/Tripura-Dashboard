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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Change password interface for ONGC Well Data Analytics Terminal">
    <title>Change Password - ONGC Terminal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; min-height:100vh;">

<div class="box">
    <h2>Change Password</h2>

    <?php if (!empty($error)) { ?>
        <div class="msg error"><?= $error ?></div>
    <?php } ?>

    <?php if (!empty($success)) { ?>
        <div class="msg success"><?= $success ?></div>
    <?php } ?>

    <form method="POST">
        <input type="password" name="old_password" placeholder="Current Password" required style="margin-bottom: 15px;">
        <input type="password" name="new_password" placeholder="New Password" required style="margin-bottom: 15px;">
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required style="margin-bottom: 15px;">
        <button type="submit">Update Password</button>
    </form>

    <a href="index.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>
