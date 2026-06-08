<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "it9_forms";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

?>