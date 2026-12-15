
document.addEventListener("DOMContentLoaded", function () {

    const search = document.getElementById("admin-product-search");
    const category = document.getElementById("admin-category-filter");
    const stock = document.getElementById("admin-stock-filter");

    const count = document.getElementById("admin-product-count");
    const empty = document.getElementById("admin-products-empty");

    const rows = document.querySelectorAll(".admin-product-row");

    const modal = document.getElementById("product-modal");
    const form = document.getElementById("admin-product-form");

    const dataElement = document.getElementById("admin-products-data");

    if (!modal || !form || !dataElement) return;

    let products = [];

    try {

        products = JSON.parse(dataElement.textContent);

    } catch (error) {

        console.error("Unable to load product data.", error);

        return;

    }

    // Product search and filtering

    function filterProducts() {

        const keyword = search.value.trim().toLowerCase();

        const selectedCategory = category.value;
        const selectedStock = stock.value;

        let visible = 0;

        rows.forEach(function (row) {

            const name = row.dataset.name.toLowerCase();
            const brand = row.dataset.brand.toLowerCase();

            const productStock = Number(row.dataset.stock);

            const matchesSearch =
                name.includes(keyword) ||
                brand.includes(keyword);

            const matchesCategory =
                selectedCategory === "" ||
                row.dataset.category === selectedCategory;

            let matchesStock = true;

            if (selectedStock === "available") {

                matchesStock = productStock > 0;

            } else if (selectedStock === "low") {

                matchesStock =
                    productStock > 0 &&
                    productStock <= 5;

            } else if (selectedStock === "out") {

                matchesStock = productStock === 0;

            }

            const show =
                matchesSearch &&
                matchesCategory &&
                matchesStock;

            row.hidden = !show;

            if (show) visible++;

        });

        count.textContent =
            visible + " of " + rows.length + " products";

        empty.hidden = visible !== 0;

    }

    search.addEventListener("input", filterProducts);

    category.addEventListener("change", filterProducts);

    stock.addEventListener("change", filterProducts);

    // Open Add Product modal

    document.getElementById("add-product-btn")
        .addEventListener("click", function () {

            form.reset();

            document.getElementById("product-modal-title")
                .textContent = "Add Product";

            document.getElementById("product-action")
                .value = "add";

            document.getElementById("product-id")
                .value = "";

            modal.showModal();

        });

    // Open Edit Product modal

    document.querySelectorAll(".admin-edit-btn")
        .forEach(function (button) {

            button.addEventListener("click", function () {

                const id = Number(button.dataset.id);

                const product = products.find(function (item) {

                    return Number(item.id) === id;

                });

                if (!product) return;

                form.reset();

                document.getElementById("product-modal-title")
                    .textContent = "Edit Product";

                document.getElementById("product-action")
                    .value = "edit";

                document.getElementById("product-id")
                    .value = product.id;

                document.getElementById("product-name")
                    .value = product.name;

                document.getElementById("product-brand")
                    .value = product.brand || "";

                document.getElementById("product-category")
                    .value = product.category_id;

                document.getElementById("product-stock")
                    .value = product.stock;

                document.getElementById("product-price")
                    .value = product.price;

                document.getElementById("product-old-price")
                    .value = product.old_price ?? "";

                document.getElementById("product-image")
                    .value = product.image || "";

                document.getElementById("product-description")
                    .value = product.description || "";

                modal.showModal();

            });

        });

    // Close modal

    document.getElementById("close-product-modal")
        .addEventListener("click", function () {

            modal.close();

        });

    document.getElementById("cancel-product-modal")
        .addEventListener("click", function () {

            modal.close();

        });

    filterProducts();

});
