
document.addEventListener("DOMContentLoaded", function () {

    const grid = document.getElementById("wishlist-grid");
    const empty = document.getElementById("wishlist-empty");
    const count = document.getElementById("wishlist-count");
    const clearButton = document.getElementById("clear-wishlist");
    const message = document.getElementById("wishlist-message");

    if (!grid || !empty || !count || !clearButton) return;

    const cards = Array.from(
        grid.querySelectorAll(".shop-product-card")
    );

    // Read saved wishlist

    function getWishlist() {

        try {

            const saved = JSON.parse(
                localStorage.getItem("torquexWishlist") || "[]"
            );

            return Array.isArray(saved)
                ? saved.map(Number)
                : [];

        } catch {

            return [];

        }

    }

    // Display saved products

    function renderWishlist() {

        const wishlist = getWishlist();

        let total = 0;

        cards.forEach(function (card) {

            const id = Number(card.dataset.id);

            const saved = wishlist.includes(id);

            card.hidden = !saved;

            if (saved) total++;

            const button = card.querySelector(".shop-wishlist");

            if (button) {

                button.classList.toggle("active", saved);

                button.setAttribute(
                    "aria-pressed",
                    String(saved)
                );

                const icon = button.querySelector("i");

                if (icon) {

                    icon.className = saved
                        ? "fa-solid fa-heart"
                        : "fa-regular fa-heart";

                }

            }

        });

        count.textContent = total + " Saved Products";

        grid.hidden = total === 0;

        empty.hidden = total !== 0;

        clearButton.disabled = total === 0;

    }

    // Refresh after existing product wishlist handler

    grid.addEventListener("click", function (event) {

        if (event.target.closest(".shop-wishlist")) {

            renderWishlist();

        }

    });

    // Clear entire wishlist

    clearButton.addEventListener("click", function () {

        if (!confirm("Remove all saved products?")) return;

        try {

            localStorage.setItem(
                "torquexWishlist",
                JSON.stringify([])
            );

            renderWishlist();

            message.textContent = "Wishlist cleared.";

        } catch {

            message.textContent = "Unable to clear wishlist.";

        }

    });

    // Synchronize browser tabs

    window.addEventListener("storage", function (event) {

        if (event.key === "torquexWishlist" ||
            event.key === null) {

            renderWishlist();

        }

    });

    // Initial display

    renderWishlist();

});
