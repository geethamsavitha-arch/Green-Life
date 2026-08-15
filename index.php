<?php

session_start();

/*
    If the user is already logged in,
    go directly to the dashboard.
*/
if (isset($_SESSION["username"])) {

    header("Location: dashboard.php");
    exit();

}

/*
    If the user is not logged in,
    send them to the login page.
*/
header("Location: login.php");
exit();

?>