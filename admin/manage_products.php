
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
</head>
<body>

<h1>Manage Store Products</h1>

<p><a href="dashboard.php">Back to Dashboard</a></p>

<p><a href="add_product.php">Add New Product</a></p>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Actions</th>
    </tr>

    <?php while ($product = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $product["id"]; ?></td>

            <td><?php echo htmlspecialchars($product["name"]); ?></td>

            <td>$<?php echo number_format($product["price"], 2); ?></td>

            <td><?php echo $product["stock"]; ?></td>

            <td>
                <a href="edit_product.php?id=<?php echo $product["id"]; ?>">
    Edit
</a>

<form method="POST" action="delete_product.php"
      onsubmit="return confirm('Are you sure you want to delete this product?');"
      style="display:inline;">

    <input type="hidden" name="id"
           value="<?php echo $product["id"]; ?>">

    <button type="submit">Delete</button>
</form>
            </td>
        </tr>
    <?php } ?>

</table>

</body>
</html>

<?php
$conn->close();
?>
