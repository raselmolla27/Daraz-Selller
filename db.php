<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "daraz_seller_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>