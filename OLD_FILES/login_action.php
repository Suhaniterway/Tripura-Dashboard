<?php
session_start();
include "db.php";

/* =========================
   SESSION TIMEOUT SETTING
========================= */
define("SESSION_TIMEOUT", 600); // 10 minutes

/* =========================
   LOGIN DATA
========================= */
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

/* =========================
   AUTH QUERY
========================= */
$sql = "SELECT * FROM users 
        WHERE username='$username' 
        AND password='$password'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 1) {

    $row = mysqli_fetch_assoc($result);

    /* =========================
       SESSION VARIABLES
    ========================= */
    $_SESSION['login'] = true;
    $_SESSION['username'] = $row['username'];
    $_SESSION['LAST_ACTIVITY'] = time();   // track activity
    $_SESSION['TIMEOUT'] = SESSION_TIMEOUT;

    header("Location: index.php");
    exit();

} else {
    echo "<script>
            alert('Invalid Username or Password');
            window.location='login.php';
          </script>";
}
?>
