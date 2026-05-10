<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "campus_corner_361";

$server = new mysqli($host, $user, $pass);

if ($server->connect_error) {
    die("Server connection failed: " . $server->connect_error);
}

$server->query("CREATE DATABASE IF NOT EXISTS $dbname");

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
