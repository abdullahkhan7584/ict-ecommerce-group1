
// TorqueX Shopping Cart and Wishlist

// Load saved data from browser storage

function loadProductData(key) {

    try {

        const data = JSON.parse(localStorage.getItem(key));

        return Array.isArray(data) ? data : [];

    } catch (error) {

        console.error("Unable to load saved data.");

        return [];

    }

}


// Shopping cart and wishlist arrays

let torqueCart = loadProductData("torquexCart");

let torqueWishlist = loadProductData("torquexWishlist");


// Save data to localStorage

function saveProductData(key, data) {

    try {

        localStorage.setItem(key, JSON.stringify(data));

        return true;

    } catch (error) {

        console.error("Unable to save data.");

        return false;

    }

}


// Update navigation cart counter

function updateCartCount() {

    const cartCount = document.getElementById("cart-count");

    let totalQuantity = 0;

    torqueCart.forEach(function (product) {

        totalQuantity += product.quantity;

    });

    if (cartCount) {

        cartCount.textContent = totalQuantity;

    }

}


// Display notification

function showProductNotification(message) {

    const previousNotification =
        document.querySelector(".product-notification");

    if (previousNotification) {

        previousNotification.remove();

    }

    const notification = document.createElement("div");

    notification.className = "product-notification";

    notification.setAttribute("role", "status");

    notification.textContent = message;

    document.body.appendChild(notification);

    setTimeout(function () {

        notification.classList.add("notification-visible");

    }, 10);

    setTimeout(function () {

        notification.classList.remove("notification-visible");

        setTimeout(function () {

            notification.remove();

        }, 300);

    }, 2500);

}


// Add to Cart functionality

const cartButtons = document.querySelectorAll(".add-to-cart");

cartButtons.forEach(function (button) {

    button.addEventListener("click", function () {

        const productId = Number(button.dataset.id);

        const productName = button.dataset.name;

        const productPrice = Number(button.dataset.price);

        const productImage = button.dataset.image;


        // Validate product information

        if (
            !Number.isInteger(productId) ||
            productId <= 0 ||
            !productName ||
            !Number.isFinite(productPrice) ||
            productPrice <= 0
        ) {

            showProductNotification("Invalid product information.");

            return;

        }


        // Check whether product already exists

        const existingProduct = torqueCart.find(function (product) {

            return product.id === productId;

        });


        if (existingProduct) {

            existingProduct.quantity++;

        } else {

            torqueCart.push({

                id: productId,
                name: productName,
                price: productPrice,
                image: productImage,
                quantity: 1

            });

        }


        // Save cart and update counter

        const saved = saveProductData("torquexCart", torqueCart);

        updateCartCount();


        // Change button temporarily

        button.classList.add("added");

        button.disabled = true;

        button.innerHTML =
            '<i class="fa-solid fa-check"></i> ADDED TO CART';


        // Show confirmation

        showProductNotification(
            saved
                ? productName + " added to cart!"
                : "Added for this session. Browser storage unavailable."
        );


        // Restore original button

        setTimeout(function () {

            button.classList.remove("added");

            button.disabled = false;

            button.innerHTML =
                '<i class="fa-solid fa-cart-shopping"></i> ADD TO CART';

        }, 1200);

    });

});


// Update wishlist button appearance

function updateWishlistButtons() {

    const wishlistButtons =
        document.querySelectorAll(".wishlist-btn");

    wishlistButtons.forEach(function (button) {

        const productId = Number(button.dataset.id);

        const isSaved = torqueWishlist.includes(productId);

        button.classList.toggle("active", isSaved);

        button.setAttribute("aria-pressed", String(isSaved));

        button.setAttribute(
            "aria-label",
            isSaved ? "Remove from wishlist" : "Add to wishlist"
        );

        button.innerHTML = isSaved
            ? '<i class="fa-solid fa-heart"></i>'
            : '<i class="fa-regular fa-heart"></i>';

    });

}


// Wishlist functionality

const wishlistButtons =
    document.querySelectorAll(".wishlist-btn");

wishlistButtons.forEach(function (button) {

    button.addEventListener("click", function () {

        const productId = Number(button.dataset.id);

        if (!Number.isInteger(productId) || productId <= 0) {

            return;

        }

        const alreadySaved = torqueWishlist.includes(productId);

        if (alreadySaved) {

            torqueWishlist = torqueWishlist.filter(function (id) {

                return id !== productId;

            });

        } else {

            torqueWishlist.push(productId);

        }

        const saved = saveProductData(
            "torquexWishlist",
            torqueWishlist
        );

        updateWishlistButtons();

        if (!saved) {

            showProductNotification(
                "Wishlist updated for this session only."
            );

        } else {

            showProductNotification(
                alreadySaved
                    ? "Product removed from wishlist."
                    : "Product added to wishlist!"
            );

        }

    });

});


// Restore saved cart and wishlist on page load

updateCartCount();

updateWishlistButtons();


// ==========================================
// SHOP CART AND WISHLIST INTEGRATION
// ==========================================

document.addEventListener("DOMContentLoaded", function () {

    const cartButtons = document.querySelectorAll(".shop-add-cart");
    const wishlistButtons = document.querySelectorAll(".shop-wishlist");

    function readStorage(key) {

        try {
            const data = JSON.parse(localStorage.getItem(key) || "[]");
            return Array.isArray(data) ? data : [];
        } catch {
            return [];
        }

    }

    // Notification

    function showShopMessage(message, error = false) {

        let toast = document.getElementById("shop-toast");

        if (!toast) {
            toast = document.createElement("div");
            toast.id = "shop-toast";
            toast.setAttribute("role", "status");
            document.body.appendChild(toast);
        }

        toast.textContent = message;
        toast.classList.toggle("error", error);
        toast.classList.add("visible");

        clearTimeout(showShopMessage.timer);

        showShopMessage.timer = setTimeout(function () {
            toast.classList.remove("visible");
        }, 3000);

    }

    // Update cart counter

    function updateShopCartCount() {

        const cart = readStorage("torquexCart");

        const total = cart.reduce(function (sum, item) {
            return sum + (Number(item.quantity) || 0);
        }, 0);

        const counter = document.getElementById("cart-count");

        if (counter) {
            counter.textContent = total;
        }

    }

    // Add products to cart

    cartButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const id = Number(button.dataset.id);
            const stock = Number(button.dataset.stock);

            if (!Number.isInteger(stock) || stock <= 0) {
                showShopMessage("Product is unavailable.", true);
                return;
            }

            const cart = readStorage("torquexCart");

            const existing = cart.find(function (item) {
                return Number(item.id) === id;
            });

            const currentQuantity = existing
                ? Number(existing.quantity) || 0
                : 0;

            if (currentQuantity >= stock) {
                showShopMessage("Maximum available stock reached.", true);
                return;
            }

            if (existing) {

                existing.quantity = currentQuantity + 1;

            } else {

                cart.push({
                    id: id,
                    name: button.dataset.name,
                    price: Number(button.dataset.price),
                    image: button.dataset.image,
                    quantity: 1
                });

            }

            try {

                localStorage.setItem(
                    "torquexCart",
                    JSON.stringify(cart)
                );

                updateShopCartCount();

                showShopMessage(
                    button.dataset.name + " added to cart!"
                );

            } catch {

                showShopMessage("Unable to save cart.", true);

            }

        });

    });

    // Update wishlist appearance

    function updateShopWishlist() {

        const wishlist = readStorage("torquexWishlist");

        wishlistButtons.forEach(function (button) {

            const id = Number(button.dataset.id);

            const active = wishlist.some(function (item) {
                return Number(item) === id;
            });

            button.classList.toggle("active", active);

            button.setAttribute("aria-pressed", String(active));

            button.querySelector("i").className = active
                ? "fa-solid fa-heart"
                : "fa-regular fa-heart";

        });

    }

    // Add or remove wishlist products

    wishlistButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const id = Number(button.dataset.id);

            let wishlist = readStorage("torquexWishlist");

            const exists = wishlist.some(function (item) {
                return Number(item) === id;
            });

            if (exists) {

                wishlist = wishlist.filter(function (item) {
                    return Number(item) !== id;
                });

            } else {

                wishlist.push(id);

            }

            try {

                localStorage.setItem(
                    "torquexWishlist",
                    JSON.stringify(wishlist)
                );

                updateShopWishlist();

                showShopMessage(
                    exists
                    ? "Removed from wishlist."
                    : "Added to wishlist!"
                );

            } catch {

                showShopMessage("Unable to save wishlist.", true);

            }

        });

    });

    updateShopCartCount();
    updateShopWishlist();

    window.addEventListener("storage", function () {
        updateShopCartCount();
        updateShopWishlist();
    });

});
