<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "saudi_season";

$con = mysqli_connect($host, $user, $pass, $db);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
