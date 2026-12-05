<?php
require_once "config/database.php";

// Get all products from the database
$sql = "SELECT id, name, description, price, stock, image FROM products";
$result = $conn->query($sql);

$products = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Return products as JSON
header("Content-Type: application/json");
echo json_encode($products);

$conn->close();
?>