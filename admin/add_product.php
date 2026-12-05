
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $price = $_POST["price"] ?? "";
    $stock = $_POST["stock"] ?? "";
    $image = trim($_POST["image"] ?? "");

    if (
        $name === "" ||
        !is_numeric($price) ||
        $price < 0 ||
        filter_var($stock, FILTER_VALIDATE_INT) === false ||
        $stock < 0
    ) {
        $message = "Please enter a valid name, price, and stock quantity.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO products (name, description, price, stock, image)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssdis",
            $name,
            $description,
            $price,
            $stock,
            $image
        );

        if ($stmt->execute()) {
            $message = "Product added successfully!";
        } else {
            $message = "Error adding product.";
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
</head>
<body>

<h1>Add a New Product</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Product Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Price ($):</label><br>
    <input type="number" name="price" min="0" step="0.01" required><br><br>

    <label>Stock Quantity:</label><br>
    <input type="number" name="stock" min="0" step="1" required><br><br>

    <label>Image Path (optional):</label><br>
    <input type="text" name="image"
           placeholder="assets/images/product.jpg"><br><br>

    <button type="submit">Add Product</button>

</form>

<br>

<a href="dashboard.php">Back to Dashboard</a><br>
<a href="../index.php">View Online Store</a>

</body>
</html>
