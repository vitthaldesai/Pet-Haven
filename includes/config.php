<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "vitthal";

$conn = new mysqli($host, $user, $pass, $db, 3307);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>