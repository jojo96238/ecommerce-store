
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$message = "";

if (!isset($_GET["id"]) || !filter_var($_GET["id"], FILTER_VALIDATE_INT)) {
    die("Invalid product ID.");
}

$id = (int) $_GET["id"];

// Get the existing product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    die("Product not found.");
}

// Update the product when the form is submitted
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
        $message = "Please enter valid product information.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE products
             SET name = ?, description = ?, price = ?, stock = ?, image = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssdisi",
            $name,
            $description,
            $price,
            $stock,
            $image,
            $id
        );

        if ($stmt->execute()) {
            $message = "Product updated successfully!";

            // Reload the updated product
            $stmt->close();

            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
        } else {
            $message = "Error updating product.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
</head>
<body>

<h1>Edit Product</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Product Name:</label><br>
    <input type="text" name="name"
        value="<?php echo htmlspecialchars($product["name"]); ?>"
        required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required><?php
        echo htmlspecialchars($product["description"]);
    ?></textarea><br><br>

    <label>Price ($):</label><br>
    <input type="number" name="price" min="0" step="0.01"
        value="<?php echo htmlspecialchars($product["price"]); ?>"
        required><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stock" min="0" step="1"
        value="<?php echo htmlspecialchars($product["stock"]); ?>"
        required><br><br>

    <label>Image Path:</label><br>
    <input type="text" name="image"
        value="<?php echo htmlspecialchars($product["image"] ?? ""); ?>"><br><br>

    <button type="submit">Save Changes</button>

</form>

<br>
<a href="manage_products.php">Back to Manage Products</a>

</body>
</html>

<?php
$conn->close();
?>
