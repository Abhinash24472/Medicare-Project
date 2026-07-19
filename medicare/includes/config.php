<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "medicare";

/* DATABASE CONNECTION */
$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

/* BASE URL (IMPORTANT) */
define("BASE_URL", "/medicare/");
?>