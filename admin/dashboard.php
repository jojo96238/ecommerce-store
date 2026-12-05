<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Welcome to Your Store Admin Dashboard!</h1>

<p>
    Hello,
    <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>!
</p>

<h2>Product Management</h2>

<ul>
    <li><a href="add_product.php">Add New Product</a></li>
    <li><a href="../index.php">View Online Store</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>