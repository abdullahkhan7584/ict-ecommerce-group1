
document.addEventListener("DOMContentLoaded", function () {

    const quantity = document.getElementById("product-quantity");
    const minus = document.getElementById("quantity-minus");
    const plus = document.getElementById("quantity-plus");
    const cartButton = document.getElementById("detail-add-cart");
    const wishlistButton = document.getElementById("detail-wishlist");
    const message = document.getElementById("product-message");

    if (!cartButton || !quantity || !wishlistButton) return;

    const stock = Number(cartButton.dataset.stock);
    const id = Number(cartButton.dataset.id);

    function readStorage(key) {
        try {
            const data = JSON.parse(localStorage.getItem(key) || "[]");
            return Array.isArray(data) ? data : [];
        } catch {
            return [];
        }
    }

    function showMessage(text, error = false) {
        message.textContent = text;
        message.classList.toggle("error", error);
    }

    // Quantity selector

    minus.disabled = stock === 0;
    plus.disabled = stock === 0;

    minus.addEventListener("click", function () {

        if (Number(quantity.value) > 1) {
            quantity.value = Number(quantity.value) - 1;
        }

    });

    plus.addEventListener("click", function () {

        if (Number(quantity.value) < stock) {
            quantity.value = Number(quantity.value) + 1;
        }

    });

    // Add to cart

    cartButton.addEventListener("click", function () {

        const cart = readStorage("torquexCart");

        const amount = Number(quantity.value);

        const existing = cart.find(item => Number(item.id) === id);

        const existingQuantity = existing
            ? Number(existing.quantity) || 0
            : 0;

        if (existingQuantity + amount > stock) {

            showMessage("Requested quantity exceeds available stock.", true);
            return;

        }

        if (existing) {

            existing.quantity = existingQuantity + amount;

        } else {

            cart.push({
                id: id,
                name: cartButton.dataset.name,
                price: Number(cartButton.dataset.price),
                image: cartButton.dataset.image,
                quantity: amount
            });

        }

        try {

            localStorage.setItem("torquexCart", JSON.stringify(cart));

            const count = cart.reduce(
                (sum, item) => sum + (Number(item.quantity) || 0),
                0
            );

            const counter = document.getElementById("cart-count");

            if (counter) counter.textContent = count;

            showMessage("Product successfully added to cart!");

        } catch {

            showMessage("Unable to save your cart.", true);

        }

    });

    // Wishlist

    function updateWishlist() {

        const wishlist = readStorage("torquexWishlist");

        const active = wishlist.some(item => Number(item) === id);

        wishlistButton.classList.toggle("active", active);

        wishlistButton.setAttribute("aria-pressed", String(active));

        wishlistButton.querySelector("i").className = active
            ? "fa-solid fa-heart"
            : "fa-regular fa-heart";

    }

    wishlistButton.addEventListener("click", function () {

        let wishlist = readStorage("torquexWishlist");

        const exists = wishlist.some(item => Number(item) === id);

        if (exists) {

            wishlist = wishlist.filter(item => Number(item) !== id);

        } else {

            wishlist.push(id);

        }

        try {

            localStorage.setItem(
                "torquexWishlist",
                JSON.stringify(wishlist)
            );

            updateWishlist();

            showMessage(exists
                ? "Removed from wishlist."
                : "Added to wishlist!");

        } catch {

            showMessage("Unable to save your wishlist.", true);

        }

    });

    updateWishlist();

});
