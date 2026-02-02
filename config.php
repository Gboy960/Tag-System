<?php
$servername = "192.168.50.79:3306";
$username = "root";
$password = "jcf13merci";
$dbname = "rfid";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
