
document.addEventListener("DOMContentLoaded", function () {

    const itemsContainer = document.getElementById("cart-items");
    const cartLayout = document.getElementById("cart-layout");
    const emptyCart = document.getElementById("empty-cart");
    const message = document.getElementById("cart-message");
    const checkoutButton = document.getElementById("checkout-button");

    const catalogue = JSON.parse(
        document.getElementById("cart-catalogue").textContent
    );

    const freeDeliveryLimit = 20000;
    const deliveryCharge = 350;

    let cart = [];

    // Load saved cart

    function loadCart() {

        try {

            const saved = JSON.parse(
                localStorage.getItem("torquexCart") || "[]"
            );

            return Array.isArray(saved) ? saved : [];

        } catch {

            return [];

        }

    }

    // Validate products using catalogue

    function validateCart(savedCart) {

        const validCart = [];

        savedCart.forEach(function (item) {

            if (!item || typeof item !== "object") return;

            const product = catalogue.find(function (p) {
                return Number(p.id) === Number(item.id);
            });

            if (!product || Number(product.stock) <= 0) return;

            const quantity = Math.min(
                Number(product.stock),
                Math.max(1, Math.floor(Number(item.quantity) || 1))
            );

            const existing = validCart.find(function (p) {
                return p.id === Number(product.id);
            });

            if (existing) {

                existing.quantity = Math.min(
                    Number(product.stock),
                    existing.quantity + quantity
                );

            } else {

                validCart.push({
                    id: Number(product.id),
                    name: product.name,
                    category: product.category,
                    price: Number(product.price),
                    image: product.image,
                    stock: Number(product.stock),
                    quantity: quantity
                });

            }

        });

        return validCart;

    }

    function formatPrice(price) {

        return "Rs. " + price.toLocaleString("en-PK");

    }

    // Save cart and update header

    function saveCart() {

        try {

            localStorage.setItem(
                "torquexCart",
                JSON.stringify(cart)
            );

            updateCounter();

            return true;

        } catch {

            message.textContent = "Unable to save cart changes.";

            return false;

        }

    }

    function updateCounter() {

        const count = cart.reduce(function (sum, item) {
            return sum + item.quantity;
        }, 0);

        const counter = document.getElementById("cart-count");

        if (counter) counter.textContent = count;

    }

    // Create HTML elements safely

    function createElement(tag, className, text) {

        const element = document.createElement(tag);

        if (className) element.className = className;

        if (text !== undefined) element.textContent = text;

        return element;

    }

    // Create individual cart item

    function createCartItem(item) {

        const row = createElement("div", "cart-item");

        const image = createElement("img");

        image.src = item.image;
        image.alt = item.name;

        const info = createElement("div", "cart-item-info");

        const name = createElement(
            "a",
            "cart-item-name",
            item.name
        );

        name.href = "product.php?id=" + item.id;

        const category = createElement(
            "p",
            "cart-item-category",
            item.category
        );

        const price = createElement(
            "p",
            "cart-item-price",
            formatPrice(item.price)
        );

        // Quantity controls

        const quantity = createElement("div", "cart-quantity");

        const minus = createElement("button", "", "−");
        const plus = createElement("button", "", "+");

        minus.type = "button";
        plus.type = "button";

        minus.setAttribute("aria-label", "Decrease quantity");
        plus.setAttribute("aria-label", "Increase quantity");

        const number = createElement(
            "span",
            "",
            item.quantity
        );

        minus.disabled = item.quantity <= 1;
        plus.disabled = item.quantity >= item.stock;

        minus.addEventListener("click", function () {
            changeQuantity(item.id, -1);
        });

        plus.addEventListener("click", function () {
            changeQuantity(item.id, 1);
        });

        quantity.append(minus, number, plus);

        info.append(name, category, price, quantity);

        // Product subtotal and remove button

        const right = createElement("div", "cart-item-right");

        const total = createElement(
            "strong",
            "cart-item-total",
            formatPrice(item.price * item.quantity)
        );

        const remove = createElement(
            "button",
            "remove-cart-item",
            "Remove"
        );

        remove.type = "button";

        remove.addEventListener("click", function () {

            cart = cart.filter(function (p) {
                return p.id !== item.id;
            });

            const saved = saveCart();

            renderCart();

            if (saved) {
                message.textContent = "Product removed from cart.";
            }

        });

        right.append(total, remove);

        row.append(image, info, right);

        return row;

    }

    // Change quantity

    function changeQuantity(id, change) {

        const item = cart.find(function (p) {
            return p.id === id;
        });

        if (!item) return;

        const newQuantity = item.quantity + change;

        if (newQuantity < 1 || newQuantity > item.stock) {
            return;
        }

        item.quantity = newQuantity;

        saveCart();
        renderCart();

    }

    // Calculate order totals

    function updateSummary() {

        const totalItems = cart.reduce(function (sum, item) {
            return sum + item.quantity;
        }, 0);

        const subtotal = cart.reduce(function (sum, item) {
            return sum + item.price * item.quantity;
        }, 0);

        const delivery = subtotal === 0 ||
                         subtotal >= freeDeliveryLimit
            ? 0
            : deliveryCharge;

        const total = subtotal + delivery;

        document.getElementById("summary-items").textContent =
            totalItems;

        document.getElementById("cart-subtotal").textContent =
            formatPrice(subtotal);

        document.getElementById("cart-delivery").textContent =
            delivery === 0 && subtotal > 0
                ? "FREE"
                : formatPrice(delivery);

        document.getElementById("cart-total").textContent =
            formatPrice(total);

        const deliveryMessage =
            document.getElementById("delivery-message");

        if (subtotal >= freeDeliveryLimit) {

            deliveryMessage.textContent =
                "Your order qualifies for free delivery!";

        } else {

            deliveryMessage.textContent =
                "Add " +
                formatPrice(freeDeliveryLimit - subtotal) +
                " more for free delivery.";

        }

        checkoutButton.disabled = cart.length === 0;

    }

    // Display shopping cart

    function renderCart() {

        itemsContainer.replaceChildren();

        cartLayout.hidden = cart.length === 0;
        emptyCart.hidden = cart.length !== 0;

        cart.forEach(function (item) {

            itemsContainer.appendChild(
                createCartItem(item)
            );

        });

        updateSummary();
        updateCounter();

    }

    // Clear entire cart

    document.getElementById("clear-cart")
        .addEventListener("click", function () {

            if (!confirm("Remove all products from your cart?")) {
                return;
            }

            cart = [];

            const saved = saveCart();

            renderCart();

            if (saved) {
                message.textContent = "Shopping cart cleared.";
            }

        });

    // Checkout will be connected in the next step

    checkoutButton.addEventListener("click", function () {

    if (cart.length === 0) return;

    if (saveCart()) {
        window.location.href = "checkout.php";
    }

});
    // Synchronize changes from another browser tab

    window.addEventListener("storage", function (event) {

        if (event.key === "torquexCart" || event.key === null) {

            cart = validateCart(loadCart());

            renderCart();

        }

    });

    // Initial loading

    cart = validateCart(loadCart());

    saveCart();
    renderCart();

});
