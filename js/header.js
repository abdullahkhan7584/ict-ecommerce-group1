
document.addEventListener("DOMContentLoaded", function () {

    const searchToggle = document.getElementById("tx-search-toggle");

    const searchPanel = document.getElementById("tx-search-panel");

    const searchInput = document.getElementById("tx-search-input");

    const menuToggle = document.getElementById("tx-menu-toggle");

    const navigation = document.getElementById("tx-navigation");


    if (!searchToggle || !searchPanel || !searchInput ||
        !menuToggle || !navigation) {

        return;

    }


    // Open or close search panel

    function toggleSearch(open) {

        searchPanel.hidden = !open;

        searchToggle.setAttribute("aria-expanded", String(open));

        searchToggle.querySelector("i").className = open
            ? "fa-solid fa-xmark"
            : "fa-solid fa-magnifying-glass";

        if (open) {

            toggleMenu(false);

            searchInput.focus();

        }

    }


    // Open or close mobile navigation

    function toggleMenu(open) {

        navigation.classList.toggle("tx-open", open);

        menuToggle.setAttribute("aria-expanded", String(open));

        menuToggle.querySelector("i").className = open
            ? "fa-solid fa-xmark"
            : "fa-solid fa-bars";

        if (open) {

            toggleSearch(false);

        }

    }


    // Search button

    searchToggle.addEventListener("click", function () {

        toggleSearch(searchPanel.hidden);

    });


    // Mobile menu button

    menuToggle.addEventListener("click", function () {

        toggleMenu(!navigation.classList.contains("tx-open"));

    });


    // Close menu after selecting a link

    navigation.querySelectorAll("a").forEach(function (link) {

        link.addEventListener("click", function () {

            toggleMenu(false);

        });

    });


    // Close search or menu using Escape

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape") {

            if (!searchPanel.hidden) {

                toggleSearch(false);

                searchToggle.focus();

            } else if (navigation.classList.contains("tx-open")) {

                toggleMenu(false);

                menuToggle.focus();

            }

        }

    });


    // Prevent empty search

    searchInput.form.addEventListener("submit", function (event) {

        searchInput.value = searchInput.value.trim();

        if (searchInput.value === "") {

            event.preventDefault();

            searchInput.focus();

        }

    });


    // Update shopping cart counter

    function updateHeaderCart() {

        let cart = [];

        try {

            cart = JSON.parse(
                localStorage.getItem("torquexCart") || "[]"
            );

        } catch (error) {

            cart = [];

        }

        if (!Array.isArray(cart)) {

            cart = [];

        }

        const total = cart.reduce(function (sum, item) {

            return sum + Math.max(
                0,
                Number(item?.quantity) || 0
            );

        }, 0);

        const cartCount = document.getElementById("cart-count");

        if (cartCount) {

            cartCount.textContent = total;

        }

    }


    updateHeaderCart();

    window.addEventListener("storage", updateHeaderCart);

});
