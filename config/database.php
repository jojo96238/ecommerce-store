<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "ecommerce_store";

// Connect to MySQL
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>