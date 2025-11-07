<?php
ini_set('display_errors',1); error_reporting(E_ALL);
require __DIR__ . '/db.php';
echo "Connected to DB!<br>";
$result = mysqli_query($conn, "SELECT COUNT(*) AS c FROM books");
$row = mysqli_fetch_assoc($result);
echo "Books in DB: " . $row['c'];