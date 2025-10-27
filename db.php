<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "motoedge"; // change to your database name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
