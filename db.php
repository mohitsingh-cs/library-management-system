<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

$host = "sql107.infinityfree.com";
$user = "if0_40354361";
$pass = "Getgrades2005";
$db   = "if0_40354361_library_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
?>
