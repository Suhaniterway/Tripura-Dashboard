<?php


/* Check login */
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

/* Timeout check */
if (isset($_SESSION['LAST_ACTIVITY']) && isset($_SESSION['TIMEOUT'])) {
    if ((time() - $_SESSION['LAST_ACTIVITY']) > $_SESSION['TIMEOUT']) {
        session_unset();
        session_destroy();
        header("Location: login.php?timeout=1");
        exit();
    }
}

/* Update activity time */
$_SESSION['LAST_ACTIVITY'] = time();
?>
