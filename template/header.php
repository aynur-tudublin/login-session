<?php
session_start();

// it checks if user is logged in
// and it allows public access for login.php, register.php, and open.php
// files
$public_pages = ['login.php', 'register.php', 'open.php'];
$current_page = basename($_SERVER['PHP_SELF']);

if(!in_array($current_page, $public_pages)) {
    if(!isset($_SESSION['Active']) || $_SESSION['Active'] == false) {
        header("location:login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../css/stylesheet.css">