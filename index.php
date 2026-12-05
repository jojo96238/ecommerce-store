<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Online Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>My Online Store</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="#products">Products</a>
        <a href="#cart">Shopping Cart</a>
    </nav>

    <div class="cart-count">
        Cart: <span id="cart-count">0</span>
    </div>
</header>

<main>
    <section class="hero">
        <h2>Welcome to Our Store!</h2>
        <p>Discover great products at great prices.</p>
        <a href="#products" class="shop-button">Shop Now</a>
    </section>

    <section id="products">
        <h2>Our Products</h2>

        <input
            type="text"
            id="search"
            placeholder="Search products..."
        >

        <div id="product-list" class="product-grid"></div>
    </section>

    <section id="cart">
        <h2>Your Shopping Cart</h2>
        <div id="cart-items">Your cart is empty.</div>
        <h3>Subtotal: $<span id="subtotal">0.00</span></h3>
    </section>
</main>

<footer>
    <p>&copy; 2026 My Online Store</p>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>