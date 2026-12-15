
// ==========================================
// TORQUEX SHOP FILTERING SYSTEM
// ==========================================

document.addEventListener("DOMContentLoaded", function () {

    const grid = document.getElementById("shop-products-grid");

    if (!grid) {
        return;
    }

    // Get all product cards

    const products = Array.from(
        grid.querySelectorAll(".shop-product-card")
    );

    // Get filter elements

    const searchInput = document.getElementById("shop-search");

    const categoryInputs = document.querySelectorAll(
        'input[name="category"]'
    );

    const brandInputs = document.querySelectorAll(
        'input[name="brand"]'
    );

    const minPrice = document.getElementById("min-price");
    const maxPrice = document.getElementById("max-price");

    const stockOnly = document.getElementById("in-stock-only");

    const sortSelect = document.getElementById("shop-sort");

    const resetButton = document.getElementById("reset-filters");

    const productCount = document.getElementById("product-count");

    const emptyState = document.getElementById("shop-empty-state");

    const clearEmptyButton = document.getElementById(
        "clear-empty-filters"
    );

    const pagination = document.getElementById("shop-pagination");


    // Pagination settings

    const productsPerPage = 12;

    let currentPage = 1;


    // ==========================================
    // FILTER PRODUCTS
    // ==========================================

    function getFilteredProducts() {

        const searchText = searchInput.value
            .trim()
            .toLowerCase();

        const selectedCategory = document.querySelector(
            'input[name="category"]:checked'
        ).value;

        const selectedBrands = Array.from(brandInputs)
            .filter(input => input.checked)
            .map(input => input.value);

        const minimum = Math.max(
            0,
            Number(minPrice.value) || 0
        );

        const maximum = maxPrice.value === ""
            ? Infinity
            : Math.max(0, Number(maxPrice.value));

        const onlyAvailable = stockOnly.checked;


        let filteredProducts = products.filter(function (product) {

            const name = product.dataset.name.toLowerCase();

            const category = product.dataset.category;

            const brand = product.dataset.brand;

            const price = Number(product.dataset.price);

            const stock = Number(product.dataset.stock);


            // Search filter

            const matchesSearch = (
                name.includes(searchText) ||
                category.toLowerCase().includes(searchText) ||
                brand.toLowerCase().includes(searchText)
            );


            // Category filter

            const matchesCategory = (
                selectedCategory === "all" ||
                category === selectedCategory
            );


            // Brand filter

            const matchesBrand = (
                selectedBrands.length === 0 ||
                selectedBrands.includes(brand)
            );


            // Price filter

            const matchesPrice = (
                price >= minimum &&
                price <= maximum
            );


            // Availability filter

            const matchesStock = (
                !onlyAvailable ||
                stock > 0
            );


            return (
                matchesSearch &&
                matchesCategory &&
                matchesBrand &&
                matchesPrice &&
                matchesStock
            );

        });


        // ==========================================
        // SORT PRODUCTS
        // ==========================================

        switch (sortSelect.value) {

            case "price-low":

                filteredProducts.sort((a, b) =>
                    Number(a.dataset.price) -
                    Number(b.dataset.price)
                );

                break;


            case "price-high":

                filteredProducts.sort((a, b) =>
                    Number(b.dataset.price) -
                    Number(a.dataset.price)
                );

                break;


            case "rating":

                filteredProducts.sort((a, b) =>
                    Number(b.dataset.rating) -
                    Number(a.dataset.rating)
                );

                break;


            case "name":

                filteredProducts.sort((a, b) =>
                    a.dataset.name.localeCompare(b.dataset.name)
                );

                break;


            default:

                filteredProducts.sort((a, b) =>
                    Number(a.dataset.id) -
                    Number(b.dataset.id)
                );

        }

        return filteredProducts;

    }


    // ==========================================
    // DISPLAY PRODUCTS
    // ==========================================

    function displayProducts() {

        const filteredProducts = getFilteredProducts();

        const totalProducts = filteredProducts.length;

        const totalPages = Math.ceil(
            totalProducts / productsPerPage
        );


        // Prevent invalid page numbers

        currentPage = Math.min(
            currentPage,
            Math.max(1, totalPages)
        );


        const start = (currentPage - 1) * productsPerPage;

        const end = start + productsPerPage;


        // Hide all product cards

        products.forEach(function (product) {

            product.hidden = true;

        });


        // Display only current page products

        filteredProducts
            .slice(start, end)
            .forEach(function (product) {

                product.hidden = false;

                grid.appendChild(product);

            });


        // Update product count

        if (totalProducts === 0) {

            productCount.textContent = "Showing 0 Products";

        } else {

            productCount.textContent =
                "Showing " +
                (start + 1) +
                "-" +
                Math.min(end, totalProducts) +
                " of " +
                totalProducts +
                " Products";

        }


        // Show empty state when no products match

        emptyState.hidden = totalProducts !== 0;

        grid.hidden = totalProducts === 0;


        // Update pagination

        createPagination(totalPages);

    }


    // ==========================================
    // CREATE PAGINATION BUTTONS
    // ==========================================

    function createPagination(totalPages) {

        pagination.innerHTML = "";

        pagination.hidden = totalPages <= 1;

        if (totalPages <= 1) {
            return;
        }


        function createButton(text, page, disabled, active) {

            const button = document.createElement("button");

            button.type = "button";

            button.textContent = text;

            button.className = "pagination-btn";

            button.disabled = disabled;


            if (active) {

                button.classList.add("active");

                button.setAttribute("aria-current", "page");

            }


            button.addEventListener("click", function () {

                currentPage = page;

                displayProducts();

                document.querySelector(".shop-toolbar")
                    .scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });

            });

            pagination.appendChild(button);

        }


        // Previous page button

        createButton(
            "Previous",
            currentPage - 1,
            currentPage === 1,
            false
        );


        // Numbered page buttons

        for (let page = 1; page <= totalPages; page++) {

            createButton(
                page,
                page,
                false,
                currentPage === page
            );

        }


        // Next page button

        createButton(
            "Next",
            currentPage + 1,
            currentPage === totalPages,
            false
        );

    }


    // ==========================================
    // APPLY FILTERS
    // ==========================================

    function applyFilters() {

        currentPage = 1;

        displayProducts();

    }


    // ==========================================
    // RESET FILTERS
    // ==========================================

    function resetFilters() {

        searchInput.value = "";

        categoryInputs.forEach(function (input) {

            input.checked = input.value === "all";

        });

        brandInputs.forEach(function (input) {

            input.checked = false;

        });

        minPrice.value = 0;

        maxPrice.value = 100000;

        stockOnly.checked = false;

        sortSelect.value = "default";

        currentPage = 1;

        displayProducts();

    }


    // ==========================================
    // EVENT LISTENERS
    // ==========================================

    searchInput.addEventListener("input", applyFilters);

    minPrice.addEventListener("input", applyFilters);

    maxPrice.addEventListener("input", applyFilters);

    stockOnly.addEventListener("change", applyFilters);

    sortSelect.addEventListener("change", applyFilters);


    categoryInputs.forEach(function (input) {

        input.addEventListener("change", applyFilters);

    });


    brandInputs.forEach(function (input) {

        input.addEventListener("change", applyFilters);

    });


    resetButton.addEventListener("click", resetFilters);

    clearEmptyButton.addEventListener("click", resetFilters);


    // ==========================================
    // READ CATEGORY AND SEARCH FROM URL
    // ==========================================

    const urlParams = new URLSearchParams(
        window.location.search
    );

    const urlCategory = urlParams.get("category");

    const urlSearch = urlParams.get("search");


    if (urlCategory) {

        categoryInputs.forEach(function (input) {

            if (input.value === urlCategory) {

                input.checked = true;

            }

        });

    }


    if (urlSearch) {

        searchInput.value = urlSearch;

    }


    // Initial product display

    displayProducts();

});
