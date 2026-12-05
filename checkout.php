<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - My Online Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Checkout</h1>
    <a href="index.php">Continue Shopping</a>
</header>

<main>
    <h2>Customer Information</h2>

    <form action="process_order.php" method="POST">

        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Email Address:</label>
        <input type="email" name="email" required>

        <label>Shipping Address:</label>
        <input type="text" name="address" required>

        <label>City:</label>
        <input type="text" name="city" required>

        <label>ZIP Code:</label>
        <input type="text" name="zip" required>

        <h2>Payment Information</h2>

        <p>Payment processing will be connected securely in a later step.</p>

        <button type="submit">Place Order</button>

    </form>
</main>

</body>
</html>