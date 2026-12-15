
document.addEventListener("DOMContentLoaded", function () {

    // Dashboard navigation

    const tabs = document.querySelectorAll(".dashboard-tab");
    const panels = document.querySelectorAll(".dashboard-panel");

    tabs.forEach(function (tab) {

        tab.addEventListener("click", function () {

            tabs.forEach(function (item) {
                item.classList.remove("active");
            });

            panels.forEach(function (panel) {
                panel.hidden = true;
            });

            tab.classList.add("active");

            const selected = document.getElementById(
                tab.dataset.panel
            );

            if (selected) selected.hidden = false;

        });

    });

    // Read browser storage safely

    function readStorage(key, fallback) {

        try {

            const value = JSON.parse(localStorage.getItem(key));

            return value === null ? fallback : value;

        } catch {

            return fallback;

        }

    }

    // Wishlist counter

    function updateWishlistCount() {

        const wishlist = readStorage("torquexWishlist", []);

        document.getElementById(
            "dashboard-wishlist-count"
        ).textContent = Array.isArray(wishlist)
            ? wishlist.length
            : 0;

    }

    // Saved vehicle

    function loadSavedVehicle() {

        const vehicle = readStorage("torquexVehicle", null);

        const name = document.getElementById(
            "garage-vehicle-name"
        );

        const year = document.getElementById(
            "garage-vehicle-year"
        );

        const remove = document.getElementById(
            "remove-saved-vehicle"
        );

        if (vehicle && vehicle.brand && vehicle.model) {

            name.textContent =
                vehicle.brand + " " + vehicle.model;

            year.textContent =
                "Model Year: " + vehicle.year;

            remove.hidden = false;

        } else {

            name.textContent = "No Vehicle Selected";

            year.textContent =
                "Select a vehicle using our Vehicle Finder.";

            remove.hidden = true;

        }

    }

    document.getElementById("remove-saved-vehicle")
        .addEventListener("click", function () {

            if (!confirm("Remove your saved vehicle?")) return;

            try {

                localStorage.removeItem("torquexVehicle");

                loadSavedVehicle();

            } catch {

                alert("Unable to remove saved vehicle.");

            }

        });

    // Maintenance history

    function loadMaintenanceHistory() {

        const history = readStorage(
            "torquexMaintenanceHistory",
            []
        );

        const container = document.getElementById(
            "dashboard-maintenance-history"
        );

        container.replaceChildren();

        if (!Array.isArray(history) || history.length === 0) {

            const message = document.createElement("p");

            message.textContent =
                "No maintenance estimates saved yet.";

            container.appendChild(message);

            return;

        }

        const message = document.createElement("p");

        message.className = "dashboard-history-item";

        message.textContent =
            history.length + " saved maintenance estimate(s). " +
            "Open Smart Garage to view complete details.";

        container.appendChild(message);

    }

    // Profile update

    const form = document.getElementById("profile-form");
    const button = document.getElementById("save-profile");
    const message = document.getElementById("profile-message");

    form.addEventListener("submit", async function (event) {

        event.preventDefault();

        button.disabled = true;
        button.textContent = "SAVING...";

        message.textContent = "";
        message.className = "";

        try {

            const response = await fetch(
                "api/update-profile.php",
                {
                    method: "POST",
                    body: new FormData(form)
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {

                throw new Error(
                    result.message || "Unable to update profile."
                );

            }

            message.textContent = result.message;
            message.className = "success";

            document.getElementById(
                "sidebar-user-name"
            ).textContent =
                result.first_name + " " + result.last_name;

            document.getElementById(
                "welcome-name"
            ).textContent = result.first_name;

        } catch (error) {

            message.textContent = error.message;
            message.className = "error";

        } finally {

            button.disabled = false;
            button.textContent = "SAVE CHANGES";

        }

    });

    // Initialize dashboard

    updateWishlistCount();
    loadSavedVehicle();
    loadMaintenanceHistory();

    window.addEventListener("storage", function () {

        updateWishlistCount();
        loadSavedVehicle();
        loadMaintenanceHistory();

    });

});
