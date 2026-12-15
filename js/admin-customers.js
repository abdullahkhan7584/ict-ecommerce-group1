
document.addEventListener("DOMContentLoaded", function () {

    const search = document.getElementById("customer-search");
    const filter = document.getElementById("customer-filter");

    const rows = document.querySelectorAll(".admin-customer-row");

    const count = document.getElementById("customer-count");
    const empty = document.getElementById("customers-empty");

    const modal = document.getElementById("customer-modal");

    const dataElement =
        document.getElementById("admin-customers-data");

    if (!modal || !dataElement) return;

    let customers = [];

    try {

        customers = JSON.parse(dataElement.textContent);

    } catch (error) {

        console.error("Unable to load customer data.", error);

        return;

    }

    // Currency formatting

    function formatPrice(value) {

        return "Rs. " + Number(value).toLocaleString(
            "en-PK",
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }
        );

    }

    // Display text safely

    function setText(id, value) {

        const element = document.getElementById(id);

        if (element) {

            element.textContent = value;

        }

    }

    // Customer search and filtering

    function filterCustomers() {

        const keyword = search.value.trim().toLowerCase();

        const selectedFilter = filter.value;

        let visible = 0;

        rows.forEach(function (row) {

            const name = row.dataset.name.toLowerCase();
            const email = row.dataset.email.toLowerCase();
            const phone = row.dataset.phone.toLowerCase();

            const orders = Number(row.dataset.orders);

            const matchesSearch =
                name.includes(keyword) ||
                email.includes(keyword) ||
                phone.includes(keyword);

            let matchesFilter = true;

            if (selectedFilter === "purchased") {

                matchesFilter = orders > 0;

            } else if (selectedFilter === "new") {

                matchesFilter = orders === 0;

            }

            const show = matchesSearch && matchesFilter;

            row.hidden = !show;

            if (show) visible++;

        });

        count.textContent =
            visible + " of " + rows.length + " customers";

        empty.hidden = visible !== 0;

    }

    search.addEventListener("input", filterCustomers);

    filter.addEventListener("change", filterCustomers);

    // Render purchase history

    function renderHistory(orders) {

        const history =
            document.getElementById("customer-order-history");

        history.replaceChildren();

        if (orders.length === 0) {

            const row = document.createElement("tr");
            const cell = document.createElement("td");

            cell.colSpan = 4;

            cell.className = "admin-empty";

            cell.textContent =
                "This customer has not placed any orders.";

            row.appendChild(cell);

            history.appendChild(row);

            return;

        }

        orders.forEach(function (order) {

            const row = document.createElement("tr");

            const reference = document.createElement("td");

            reference.className = "order-reference";

            reference.textContent = order.order_reference;

            const date = document.createElement("td");

            date.textContent =
                String(order.created_at).split(" ")[0];

            const amount = document.createElement("td");

            amount.textContent = formatPrice(order.total);

            const statusCell = document.createElement("td");

            const status = document.createElement("span");

            const allowedStatuses = [
                "pending",
                "confirmed",
                "processing",
                "shipped",
                "delivered",
                "cancelled"
            ];

            const statusName =
                String(order.status).toLowerCase();

            status.className = "admin-status";

            if (allowedStatuses.includes(statusName)) {

                status.classList.add("status-" + statusName);

            }

            status.textContent = order.status;

            statusCell.appendChild(status);

            row.append(
                reference,
                date,
                amount,
                statusCell
            );

            history.appendChild(row);

        });

    }

    // View customer profile

    document.querySelectorAll(".view-customer-btn")
        .forEach(function (button) {

            button.addEventListener("click", function () {

                const id = Number(button.dataset.id);

                const customer = customers.find(function (item) {

                    return Number(item.id) === id;

                });

                if (!customer) return;

                setText(
                    "detail-customer-name",
                    customer.first_name + " " +
                    customer.last_name
                );

                setText(
                    "detail-customer-email",
                    customer.email
                );

                setText(
                    "detail-customer-id",
                    "Customer ID: #" + customer.id
                );

                setText(
                    "detail-customer-phone",
                    "Phone: " +
                    (customer.phone || "Not provided")
                );

                setText(
                    "detail-customer-registration",
                    "Registered: " + customer.created_at
                );

                setText(
                    "detail-customer-orders",
                    "Total Orders: " + customer.total_orders
                );

                setText(
                    "detail-customer-spending",
                    "Total Spent: " +
                    formatPrice(customer.total_spent)
                );

                renderHistory(customer.orders || []);

                modal.showModal();

            });

        });

    // Close customer profile

    document.getElementById("close-customer-modal")
        .addEventListener("click", function () {

            modal.close();

        });

    document.getElementById("customer-modal-cancel")
        .addEventListener("click", function () {

            modal.close();

        });

    filterCustomers();

});
