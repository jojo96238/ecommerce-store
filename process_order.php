```php
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $address = htmlspecialchars($_POST['address']);
    $city = htmlspecialchars($_POST['city']);
    $zip = htmlspecialchars($_POST['zip']);

} else {
    header("Location: checkout.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Thank You For Your Order!</h1>

<p>Your checkout information was received successfully.</p>

<h2>Customer Information</h2>

<p>Name: <?php echo $name; ?></p>
<p>Email: <?php echo $email; ?></p>
<p>Address: <?php echo $address; ?></p>
<p>City: <?php echo $city; ?></p>
<p>ZIP Code: <?php echo $zip; ?></p>

<h2>Order Status</h2>
<p>Your order has been submitted for processing.</p>

<a href="index.php">Return to Store</a>

</body>
</html>
```