
document.addEventListener("DOMContentLoaded", function () {

    const search = document.getElementById("admin-order-search");

    const statusFilter =
        document.getElementById("admin-order-status-filter");

    const rows = document.querySelectorAll(".admin-order-row");

    const count = document.getElementById("admin-order-count");

    const empty = document.getElementById("admin-orders-empty");

    const modal = document.getElementById("order-modal");

    const dataElement = document.getElementById("admin-orders-data");

    const statusSelect =
        document.getElementById("update-order-status");

    const saveButton =
        document.getElementById("save-order-status");

    const warning =
        document.getElementById("cancellation-warning");

    const form =
        document.getElementById("order-status-form");

    if (!modal || !dataElement || !form) return;

    let orders = [];

    try {

        orders = JSON.parse(dataElement.textContent);

    } catch (error) {

        console.error("Unable to load orders.", error);
        return;

    }

    // Format Pakistani currency

    function formatPrice(price) {

        return "Rs. " + Number(price).toLocaleString(
            "en-PK",
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }
        );

    }

    // Safely display order information

    function setText(id, value) {

        const element = document.getElementById(id);

        if (element) {

            element.textContent = value || "Not provided";

        }

    }

    // Search and filter orders

    function filterOrders() {

        const keyword = search.value.trim().toLowerCase();

        const selectedStatus = statusFilter.value;

        let visible = 0;

        rows.forEach(function (row) {

            const reference =
                row.dataset.reference.toLowerCase();

            const customer =
                row.dataset.customer.toLowerCase();

            const email =
                row.dataset.email.toLowerCase();

            const matchesSearch =
                reference.includes(keyword) ||
                customer.includes(keyword) ||
                email.includes(keyword);

            const matchesStatus =
                selectedStatus === "" ||
                row.dataset.status === selectedStatus;

            const show = matchesSearch && matchesStatus;

            row.hidden = !show;

            if (show) visible++;

        });

        count.textContent =
            visible + " of " + rows.length + " orders";

        empty.hidden = visible !== 0;

    }

    search.addEventListener("input", filterOrders);

    statusFilter.addEventListener("change", filterOrders);

    // Display purchased products

    function renderOrderItems(items) {

        const container =
            document.getElementById("detail-order-items");

        container.replaceChildren();

        items.forEach(function (item) {

            const row = document.createElement("tr");

            const values = [

                item.product_name,
                item.quantity,
                formatPrice(item.price),
                formatPrice(item.total)

            ];

            values.forEach(function (value) {

                const cell = document.createElement("td");

                cell.textContent = value;

                row.appendChild(cell);

            });

            container.appendChild(row);

        });

        if (items.length === 0) {

            const row = document.createElement("tr");

            const cell = document.createElement("td");

            cell.colSpan = 4;

            cell.textContent = "No order items available.";

            row.appendChild(cell);

            container.appendChild(row);

        }

    }

    // Open order details

    document.querySelectorAll(".view-order-btn")
        .forEach(function (button) {

            button.addEventListener("click", function () {

                const id = Number(button.dataset.id);

                const order = orders.find(function (item) {

                    return Number(item.id) === id;

                });

                if (!order) return;

                setText(
                    "detail-reference",
                    order.order_reference
                );

                setText(
                    "detail-customer",
                    order.first_name + " " + order.last_name
                );

                setText("detail-email", order.email);

                setText("detail-phone", order.phone);

                setText("detail-address", order.address);

                setText("detail-city", order.city);

                setText("detail-province", order.province);

                setText("detail-postal", order.postal_code);

                setText("detail-date", order.created_at);

                setText("detail-payment", order.payment_method);

                setText(
                    "detail-status",
                    "Current Status: " + order.status
                );

                setText(
                    "detail-notes",
                    order.notes || "No additional notes."
                );

                setText(
                    "detail-subtotal",
                    formatPrice(order.subtotal)
                );

                setText(
                    "detail-delivery",
                    Number(order.delivery) === 0
                        ? "FREE"
                        : formatPrice(order.delivery)
                );

                setText(
                    "detail-total",
                    formatPrice(order.total)
                );

                renderOrderItems(order.items || []);

                document.getElementById("update-order-id")
                    .value = order.id;

                // Display only allowed status changes

                statusSelect.replaceChildren();

                const currentOption =
                    document.createElement("option");

                currentOption.value = order.status;

                currentOption.textContent =
                    order.status + " (Current)";

                statusSelect.appendChild(currentOption);

                (order.allowed_statuses || [])
                    .forEach(function (status) {

                        const option =
                            document.createElement("option");

                        option.value = status;

                        option.textContent = status;

                        statusSelect.appendChild(option);

                    });

                statusSelect.dataset.current = order.status;

                statusSelect.disabled =
                    order.allowed_statuses.length === 0;

                saveButton.disabled = true;

                warning.hidden = true;

                modal.showModal();

            });

        });

    // Enable status update only when changed

    statusSelect.addEventListener("change", function () {

        saveButton.disabled =
            statusSelect.value === statusSelect.dataset.current;

        warning.hidden =
            statusSelect.value !== "Cancelled";

    });

    // Confirm status change

    form.addEventListener("submit", function (event) {

        if (saveButton.disabled) {

            event.preventDefault();
            return;

        }

        let confirmation =
            "Update this order to " +
            statusSelect.value + "?";

        if (statusSelect.value === "Cancelled") {

            confirmation =
                "Cancel this order and restore its inventory? " +
                "This action cannot be reversed.";

        }

        if (!window.confirm(confirmation)) {

            event.preventDefault();

        } else {

            saveButton.disabled = true;

            saveButton.textContent = "UPDATING...";

        }

    });

    // Close modal

    document.getElementById("close-order-modal")
        .addEventListener("click", function () {

            modal.close();

        });

    document.getElementById("cancel-order-modal")
        .addEventListener("click", function () {

            modal.close();

        });

    filterOrders();

});
