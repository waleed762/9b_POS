<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "9b_pos";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
