<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "artisan_hiring_system_db";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional success message
// echo "Database connected successfully";

?>