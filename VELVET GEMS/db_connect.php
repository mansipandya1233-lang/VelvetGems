<?php
// Database Connection

$servername = "localhost";
$username = "root";
$password = "";
$database = "velvet_gems";

// Create Connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check Connection
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

// Uncomment the line below only if you want to test the connection.
// echo "Database Connected Successfully!";
?>