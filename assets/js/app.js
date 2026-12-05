
// ======================================
// PRODUCTS FROM MYSQL DATABASE
// ======================================

let products = [];
let cart = [];

// ======================================
// LOAD PRODUCTS FROM PHP
// ======================================

async function loadProducts() {
    const container = document.getElementById("product-list");

    try {
        const response = await fetch("products.php");

        if (!response.ok) {
            throw new Error("Unable to load products.");
        }

        products = await response.json();

        displayProducts(products);

    } catch (error) {
        console.error(error);
        container.textContent = "Unable to load products. Please try again.";
    }
}

// ======================================
// DISPLAY PRODUCTS
// ======================================

function displayProducts(items) {
    const container = document.getElementById("product-list");

    container.innerHTML = "";

    items.forEach(product => {
        const card = document.createElement("div");
        card.className = "product";

        const image = document.createElement("img");
        image.src = product.image || "https://placehold.co/300x200?text=Product";
        image.alt = product.name;

        const name = document.createElement("h3");
        name.textContent = product.name;

        const description = document.createElement("p");
        description.textContent = product.description || "";

        const price = document.createElement("p");
        price.textContent = "$" + Number(product.price).toFixed(2);

        const stock = document.createElement("p");
        stock.textContent = "Stock: " + Number(product.stock);

        const button = document.createElement("button");
        button.textContent = "Add to Cart";
        button.disabled = Number(product.stock) <= 0;

        button.addEventListener("click", () => {
            addToCart(product.id);
        });

        card.append(image, name, description, price, stock, button);
        container.appendChild(card);
    });
}

// ======================================
// ADD PRODUCTS TO CART
// ======================================

function addToCart(id) {
    const product = products.find(item => Number(item.id) === Number(id));

    if (!product) return;

    const existing = cart.find(item => Number(item.id) === Number(id));

    const quantity = existing ? existing.quantity : 0;

    if (quantity >= Number(product.stock)) {
        alert("Sorry, no more stock available.");
        return;
    }

    if (existing) {
        existing.quantity++;
    } else {
        cart.push({
            ...product,
            quantity: 1
        });
    }

    updateCart();
}

// ======================================
// UPDATE SHOPPING CART
// ======================================

function updateCart() {
    const container = document.getElementById("cart-items");

    let subtotal = 0;
    let count = 0;

    container.innerHTML = "";

    if (cart.length === 0) {
        container.textContent = "Your cart is empty.";
    }

    cart.forEach(item => {
        const total = Number(item.price) * item.quantity;

        subtotal += total;
        count += item.quantity;

        const row = document.createElement("div");
        row.className = "cart-row";

        const name = document.createElement("span");
        name.textContent = item.name + " - $" +
            Number(item.price).toFixed(2);

        const quantity = document.createElement("span");
        quantity.textContent = " Quantity: " + item.quantity + " ";

        const decrease = document.createElement("button");
        decrease.textContent = "-";
        decrease.addEventListener("click", () => {
            changeQuantity(item.id, -1);
        });

        const increase = document.createElement("button");
        increase.textContent = "+";
        increase.addEventListener("click", () => {
            changeQuantity(item.id, 1);
        });

        const remove = document.createElement("button");
        remove.textContent = "Remove";
        remove.addEventListener("click", () => {
            removeFromCart(item.id);
        });

        row.append(name, decrease, quantity, increase, remove);
        container.appendChild(row);
    });

    document.getElementById("cart-count").textContent = count;

    document.getElementById("subtotal").textContent =
        subtotal.toFixed(2);
}

// ======================================
// CHANGE QUANTITY
// ======================================

function changeQuantity(id, amount) {
    const item = cart.find(product =>
        Number(product.id) === Number(id)
    );

    const product = products.find(product =>
        Number(product.id) === Number(id)
    );

    if (!item || !product) return;

    const newQuantity = item.quantity + amount;

    if (newQuantity > Number(product.stock)) {
        alert("Sorry, no more stock available.");
        return;
    }

    if (newQuantity <= 0) {
        removeFromCart(id);
        return;
    }

    item.quantity = newQuantity;
    updateCart();
}

// ======================================
// REMOVE PRODUCT
// ======================================

function removeFromCart(id) {
    cart = cart.filter(item => Number(item.id) !== Number(id));
    updateCart();
}

// ======================================
// SEARCH PRODUCTS
// ======================================

document.getElementById("search").addEventListener("input", function() {
    const searchText = this.value.toLowerCase();

    const filteredProducts = products.filter(product =>
        product.name.toLowerCase().includes(searchText) ||
        (product.description || "").toLowerCase().includes(searchText)
    );

    displayProducts(filteredProducts);
});

// ======================================
// START STORE
// ======================================

updateCart();
loadProducts();
