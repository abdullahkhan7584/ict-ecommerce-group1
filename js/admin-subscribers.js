
document.addEventListener("DOMContentLoaded", function () {

    const search =
        document.getElementById("subscriber-search");

    const filter =
        document.getElementById("subscriber-filter");

    const count =
        document.getElementById("subscriber-count");

    const empty =
        document.getElementById("subscribers-empty");

    const rows =
        document.querySelectorAll(".admin-subscriber-row");

    if (!search || !filter || !count || !empty) return;

    // Search and filter subscribers

    function filterSubscribers() {

        const keyword =
            search.value.trim().toLowerCase();

        const selectedStatus = filter.value;

        let visible = 0;

        rows.forEach(function (row) {

            const email =
                row.dataset.email.toLowerCase();

            const status = row.dataset.status;

            const matchesSearch =
                email.includes(keyword);

            const matchesStatus =
                selectedStatus === "" ||
                status === selectedStatus;

            const show =
                matchesSearch && matchesStatus;

            row.hidden = !show;

            if (show) visible++;

        });

        count.textContent =
            visible + " of " +
            rows.length + " subscribers";

        empty.hidden = visible !== 0;

    }

    search.addEventListener(
        "input",
        filterSubscribers
    );

    filter.addEventListener(
        "change",
        filterSubscribers
    );

    // Confirm subscription status changes

    document.querySelectorAll(".subscriber-status-form")
        .forEach(function (form) {

            form.addEventListener("submit", function (event) {

                const status = form.querySelector(
                    'input[name="status"]'
                ).value;

                const message =
                    status === "active"
                    ? "Reactivate this subscriber? Only proceed if they have agreed to subscribe again."
                    : "Unsubscribe this email address?";

                if (!window.confirm(message)) {

                    event.preventDefault();

                }

            });

        });

    filterSubscribers();

});
