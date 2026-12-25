<?php

$host = "sql104.byetcluster.com";
$user = "if0_41878975";
$password = "justsake50@52";
$database = "if0_41878975_Schemehelper";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>