
document.addEventListener("DOMContentLoaded", function () {

    // Get checkout elements

    const form = document.getElementById("checkout-form");

    const orderButton =
        document.getElementById("place-order-btn") ||
        document.getElementById("place-order");

    const message = document.getElementById("checkout-message");

    const itemsContainer = document.getElementById("checkout-items");

    const subtotalElement = document.getElementById("checkout-subtotal");

    const deliveryElement = document.getElementById("checkout-delivery");

    const totalElement = document.getElementById("checkout-total");

    const catalogueElement = document.getElementById("checkout-catalogue");

    if (!form || !orderButton || !message ||
        !itemsContainer || !subtotalElement ||
        !deliveryElement || !totalElement ||
        !catalogueElement) {

        console.error("Checkout elements are missing.");
        return;

    }

    // Delivery settings

    const DELIVERY_CHARGE = 350;
    const FREE_DELIVERY_LIMIT = 15000;

    let cart = [];
    let catalogue = [];
    let validCart = [];
    let cartValid = false;
    let orderPlaced = false;

    // Format Pakistani currency

    function formatPrice(price) {

        return "Rs. " + Number(price).toLocaleString("en-PK", {
            maximumFractionDigits: 2
        });

    }

    // Display messages

    function showMessage(text, success = false) {

        message.textContent = text;

        message.style.color = success
            ? "#35c76f"
            : "#ff7777";

    }

    // Load product catalogue

    function loadCatalogue() {

        try {

            catalogue = JSON.parse(catalogueElement.textContent);

            if (!Array.isArray(catalogue)) {

                catalogue = [];

            }

        } catch (error) {

            catalogue = [];

            console.error("Unable to load catalogue.", error);

        }

    }

    // Load shopping cart

    function loadCart() {

        try {

            cart = JSON.parse(
                localStorage.getItem("torquexCart") || "[]"
            );

            if (!Array.isArray(cart)) {

                cart = [];

            }

        } catch (error) {

            cart = [];

            console.error("Unable to load cart.", error);

        }

    }

    // Validate cart against the product catalogue

    function validateCart() {

        validCart = [];
        cartValid = false;

        if (cart.length === 0) {

            showMessage("Your shopping cart is empty.");

            return false;

        }

        const usedIds = new Set();

        for (const item of cart) {

            if (!item || typeof item !== "object") {

                showMessage("Invalid shopping cart item.");

                return false;

            }

            const id = Number(item.id);
            const quantity = Number(item.quantity);

            if (!Number.isInteger(id) || id < 1 ||
                !Number.isInteger(quantity) ||
                quantity < 1 || quantity > 100) {

                showMessage("Invalid product or quantity.");

                return false;

            }

            if (usedIds.has(id)) {

                showMessage("Duplicate product found. Please review your cart.");

                return false;

            }

            usedIds.add(id);

            const product = catalogue.find(function (product) {

                return Number(product.id) === id;

            });

            if (!product) {

                showMessage("A product in your cart is no longer available.");

                return false;

            }

            if (quantity > Number(product.stock)) {

                showMessage(
                    "Insufficient stock for " + product.name +
                    ". Please update your cart."
                );

                return false;

            }

            const price = Number(product.price);

            if (!Number.isFinite(price) || price < 0) {

                showMessage("Invalid product price.");

                return false;

            }

            validCart.push({

                id: id,

                name: product.name,

                image: product.image,

                price: price,

                quantity: quantity,

                stock: Number(product.stock)

            });

        }

        cartValid = true;

        return true;

    }

    // Calculate order totals

    function calculateTotals() {

        let subtotalPaisa = 0;

        validCart.forEach(function (item) {

            subtotalPaisa +=
                Math.round(item.price * 100) * item.quantity;

        });

        const subtotal = subtotalPaisa / 100;

        let delivery = 0;

        if (validCart.length > 0 &&
            subtotal < FREE_DELIVERY_LIMIT) {

            delivery = DELIVERY_CHARGE;

        }

        return {

            subtotal: subtotal,

            delivery: delivery,

            total: subtotal + delivery

        };

    }

    // Create individual checkout product

    function createCheckoutItem(item) {

        const row = document.createElement("div");

        row.className = "checkout-item";

        const image = document.createElement("img");

        image.src = item.image;

        image.alt = item.name;

        image.loading = "lazy";

        const details = document.createElement("div");

        details.className = "checkout-item-info";

        const name = document.createElement("h4");

        name.textContent = item.name;

        const quantity = document.createElement("p");

        quantity.textContent =
            item.quantity + " × " + formatPrice(item.price);

        details.appendChild(name);

        details.appendChild(quantity);

        const price = document.createElement("strong");

        price.className = "checkout-item-price";

        price.textContent = formatPrice(
            Math.round(item.price * 100) *
            item.quantity / 100
        );

        row.appendChild(image);

        row.appendChild(details);

        row.appendChild(price);

        return row;

    }

    // Display checkout summary

    function renderCheckout() {

        itemsContainer.replaceChildren();

        orderButton.disabled = true;

        if (!validateCart()) {

            const emptyMessage = document.createElement("p");

            emptyMessage.textContent =
                "Please return to your shopping cart.";

            itemsContainer.appendChild(emptyMessage);

            subtotalElement.textContent = formatPrice(0);

            deliveryElement.textContent = formatPrice(0);

            totalElement.textContent = formatPrice(0);

            return;

        }

        validCart.forEach(function (item) {

            itemsContainer.appendChild(
                createCheckoutItem(item)
            );

        });

        const totals = calculateTotals();

        subtotalElement.textContent =
            formatPrice(totals.subtotal);

        deliveryElement.textContent =
            totals.delivery === 0
                ? "FREE"
                : formatPrice(totals.delivery);

        totalElement.textContent =
            formatPrice(totals.total);

        orderButton.disabled = false;

        message.textContent = "";

    }

    // Update header cart counter

    function updateCartCounter() {

        const counter = document.getElementById("cart-count");

        if (!counter) return;

        const count = cart.reduce(function (total, item) {

            return total + (Number(item?.quantity) || 0);

        }, 0);

        counter.textContent = count;

    }

    // Validate Pakistani mobile number

    function validatePhone(phone) {

        return /^(03[0-9]{9}|\+923[0-9]{9})$/.test(phone);

    }

    // Place order

    form.addEventListener("submit", async function (event) {

        event.preventDefault();

        if (orderPlaced || orderButton.disabled) {

            return;

        }

        if (!form.reportValidity()) {

            return;

        }

        // Reload cart before submission

        loadCart();

        if (!validateCart()) {

            return;

        }

        const data = Object.fromEntries(
            new FormData(form)
        );

        // Validate required fields

        const requiredFields = [

            "first_name",
            "last_name",
            "email",
            "phone",
            "province",
            "city",
            "address"

        ];

        for (const field of requiredFields) {

            if (!data[field] ||
                !String(data[field]).trim()) {

                showMessage("Please complete all required fields.");

                return;

            }

        }

        // Normalize phone number

        data.phone = String(data.phone)
            .replace(/[\s-]/g, "");

        if (!validatePhone(data.phone)) {

            showMessage(
                "Enter a valid Pakistani mobile number."
            );

            return;

        }

        // Validate payment method

        if (data.payment !== "cod") {

            showMessage(
                "Only Cash on Delivery is currently available."
            );

            return;

        }

        // Check customer agreement

        const agreement = form.querySelector(
            '[name="agreement"]'
        );

        if (agreement && !agreement.checked) {

            showMessage(
                "Please accept the order agreement."
            );

            return;

        }

        // Send only product IDs and quantities.
        // Actual prices are verified by the PHP API.

        data.cart = validCart.map(function (item) {

            return {

                id: item.id,

                quantity: item.quantity

            };

        });

        orderButton.disabled = true;

        orderButton.textContent = "PROCESSING ORDER...";

        message.textContent = "";

        try {

            const response = await fetch(
                "api/place-order.php",
                {

                    method: "POST",

                    headers: {

                        "Content-Type": "application/json"

                    },

                    body: JSON.stringify(data)

                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {

                throw new Error(
                    result.message || "Unable to place order."
                );

            }

            orderPlaced = true;

            // Clear shopping cart after successful order

            try {

                localStorage.removeItem("torquexCart");

            } catch (error) {

                console.error("Unable to clear cart.", error);

            }

            cart = [];

            validCart = [];

            cartValid = false;

            updateCartCounter();

            // Display confirmed database totals

            subtotalElement.textContent =
                formatPrice(result.subtotal);

            deliveryElement.textContent =
                Number(result.delivery) === 0
                    ? "FREE"
                    : formatPrice(result.delivery);

            totalElement.textContent =
                formatPrice(result.total);

            // Display successful order

            showMessage(
                "Order placed successfully! Order Reference: " +
                result.order_reference +
                " | Total: " +
                formatPrice(result.total),
                true
            );

            orderButton.textContent = "ORDER CONFIRMED";

            // Disable form fields after order confirmation

            form.querySelectorAll(
                "input, select, textarea, button"
            ).forEach(function (element) {

                element.disabled = true;

            });

            // Add customer dashboard link

            const accountLink = document.createElement("a");

            accountLink.href = "account.php";

            accountLink.textContent = "VIEW MY ACCOUNT";

            accountLink.style.display = "block";

            accountLink.style.marginTop = "20px";

            accountLink.style.color = "#e31b23";

            accountLink.style.fontWeight = "bold";

            accountLink.style.textDecoration = "none";

            message.after(accountLink);

        } catch (error) {

            showMessage(
                error.message +
                " Check your order history before retrying."
            );

            console.error("Checkout error:", error);

        } finally {

            if (!orderPlaced) {

                orderButton.disabled = !cartValid;

                orderButton.textContent = "PLACE ORDER";

            }

        }

    });

    // Detect cart changes from another browser tab

    window.addEventListener("storage", function (event) {

        if (!orderPlaced &&
            (event.key === "torquexCart" ||
             event.key === null)) {

            loadCart();

            renderCheckout();

            updateCartCounter();

        }

    });

    // Initialize checkout

    loadCatalogue();

    loadCart();

    renderCheckout();

    updateCartCounter();

});
