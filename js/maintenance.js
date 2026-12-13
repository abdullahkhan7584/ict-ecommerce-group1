
// ======================================
// TORQUEX SMART GARAGE
// Maintenance Calculator
// ======================================

document.addEventListener("DOMContentLoaded", function () {

    // Available vehicles

    const vehicleData = {
        "Toyota": [
            "Corolla", "Yaris", "Fortuner",
            "Hilux", "Prius", "Land Cruiser"
        ],

        "Honda": [
            "Civic", "City", "BR-V", "HR-V", "Accord"
        ],

        "Suzuki": [
            "Alto", "Swift", "Cultus", "Wagon R", "Every"
        ],

        "BMW": [
            "3 Series", "5 Series", "7 Series",
            "M3", "M4", "M5", "X5"
        ],

        "Mercedes-Benz": [
            "C-Class", "E-Class", "S-Class", "GLC"
        ],

        "Hyundai": [
            "Elantra", "Sonata", "Tucson", "Santa Fe"
        ],

        "Kia": [
            "Sportage", "Picanto", "Stonic", "Sorento"
        ],

        "Nissan": [
            "GT-R", "Sunny", "Patrol", "Note"
        ],

        "Audi": [
            "A3", "A4", "A6", "Q7", "RS7"
        ],

        "Porsche": [
            "911", "Cayenne", "Panamera", "Macan"
        ],

        "MG": ["HS", "ZS", "MG4"],

        "Changan": ["Alsvin", "Oshan X7"],

        "Haval": ["H6", "Jolion"]
    };


    // Access HTML elements

    const form = document.getElementById("maintenance-form");

    if (!form) return;

    const brand = document.getElementById("maintenance-brand");
    const model = document.getElementById("maintenance-model");
    const year = document.getElementById("maintenance-year");

    const mileage = document.getElementById("current-mileage");
    const lastService = document.getElementById("last-service");

    const vehicleMessage = document.getElementById("saved-vehicle-message");
    const errorMessage = document.getElementById("maintenance-error");

    const serviceCheckboxes = document.querySelectorAll(".service-checkbox");

    const estimateVehicle = document.getElementById("estimate-vehicle-name");
    const estimateMileage = document.getElementById("estimate-mileage");
    const estimateServices = document.getElementById("estimate-services");

    const partsTotal = document.getElementById("parts-total");
    const labourTotal = document.getElementById("labour-total");
    const grandTotal = document.getElementById("grand-total");

    const saveButton = document.getElementById("save-estimate");
    const printButton = document.getElementById("print-estimate");

    const recommendations = document.getElementById("maintenance-recommendations");
    const historyList = document.getElementById("history-list");

    const currentYear = new Date().getFullYear();

    let currentEstimate = null;


    // Format prices in Pakistani Rupees

    function formatPrice(amount) {

        return "Rs. " + Number(amount).toLocaleString("en-PK");

    }


    // Populate manufacturer dropdown

    Object.keys(vehicleData).sort().forEach(function (name) {

        const option = document.createElement("option");

        option.value = name;
        option.textContent = name;

        brand.appendChild(option);

    });


    // Populate manufacturing years

    for (let y = currentYear; y >= 2000; y--) {

        const option = document.createElement("option");

        option.value = y;
        option.textContent = y;

        year.appendChild(option);

    }


    // Update vehicle models

    function updateModels() {

        model.innerHTML = '<option value="">Select Model</option>';

        if (!Object.hasOwn(vehicleData, brand.value)) {

            model.disabled = true;
            return;

        }

        model.disabled = false;

        vehicleData[brand.value].forEach(function (name) {

            const option = document.createElement("option");

            option.value = name;
            option.textContent = name;

            model.appendChild(option);

        });

    }


    brand.addEventListener("change", function () {

        updateModels();

        vehicleMessage.textContent = "Select your vehicle details.";

    });


    // Retrieve vehicle from homepage Vehicle Finder

    function loadSavedVehicle() {

        try {

            const saved = JSON.parse(
                localStorage.getItem("torquexVehicle")
            );

            if (
                saved &&
                Object.hasOwn(vehicleData, saved.brand) &&
                vehicleData[saved.brand].includes(saved.model) &&
                Number.isInteger(Number(saved.year)) &&
                Number(saved.year) >= 2000 &&
                Number(saved.year) <= currentYear
            ) {

                brand.value = saved.brand;

                updateModels();

                model.value = saved.model;
                year.value = saved.year;

                vehicleMessage.textContent =
                    "Vehicle automatically detected: " +
                    saved.year + " " +
                    saved.brand + " " +
                    saved.model;

                vehicleMessage.style.color = "#28a745";

            }

        } catch (error) {

            console.error("Unable to load saved vehicle.", error);

        }

    }


    // Display error messages

    function showError(message) {

        errorMessage.style.color = "#ff646b";
        errorMessage.textContent = message;

    }


    // Clear previous calculation

    function clearEstimate() {

        currentEstimate = null;

        estimateVehicle.textContent = "No Vehicle Selected";

        estimateMileage.textContent =
            "Enter your vehicle information";

        estimateServices.innerHTML =
            "<p>No services calculated yet.</p>";

        partsTotal.textContent = formatPrice(0);
        labourTotal.textContent = formatPrice(0);
        grandTotal.textContent = formatPrice(0);

        saveButton.disabled = true;
        printButton.disabled = true;

        recommendations.innerHTML =
            "<p>Calculate an estimate to view maintenance suggestions.</p>";

    }


    // Invalidate old estimates when inputs change

    form.addEventListener("input", function () {

        clearEstimate();

        errorMessage.textContent = "";

    });

    form.addEventListener("change", function () {

        clearEstimate();

        errorMessage.textContent = "";

    });


    // Calculate maintenance estimate

    form.addEventListener("submit", function (event) {

        event.preventDefault();

        errorMessage.textContent = "";

        clearEstimate();

        const currentKm = Number(mileage.value);

        const previousKm = lastService.value === ""
            ? null
            : Number(lastService.value);


        // Validate vehicle information

        if (!brand.value || !model.value || !year.value) {

            showError("Please select all vehicle details.");

            return;

        }


        // Validate current mileage

        if (
            mileage.value.trim() === "" ||
            !Number.isInteger(currentKm) ||
            currentKm < 0 ||
            currentKm > 2000000
        ) {

            showError("Please enter a valid current mileage.");

            return;

        }


        // Validate previous service mileage

        if (
            previousKm !== null &&
            (
                !Number.isInteger(previousKm) ||
                previousKm < 0 ||
                previousKm > currentKm
            )
        ) {

            showError(
                "Last service mileage cannot be greater than current mileage."
            );

            return;

        }


        // Calculate selected services

        let selectedServices = [];

        let totalParts = 0;
        let totalLabour = 0;

        serviceCheckboxes.forEach(function (checkbox) {

            if (checkbox.checked) {

                const parts = Number(checkbox.dataset.parts);
                const labour = Number(checkbox.dataset.labour);

                totalParts += parts;
                totalLabour += labour;

                selectedServices.push({

                    id: checkbox.value,
                    name: checkbox.dataset.name,
                    parts: parts,
                    labour: labour,
                    total: parts + labour

                });

            }

        });


        if (selectedServices.length === 0) {

            showError("Please select at least one maintenance service.");

            return;

        }


        // Create estimate object

        currentEstimate = {

            id: Date.now(),

            brand: brand.value,
            model: model.value,
            year: year.value,

            mileage: currentKm,
            lastService: previousKm,

            services: selectedServices,

            parts: totalParts,
            labour: totalLabour,

            total: totalParts + totalLabour,

            date: new Date().toISOString()

        };


        displayEstimate(currentEstimate);

        generateRecommendations(currentEstimate);

        saveButton.disabled = false;
        printButton.disabled = false;

    });


    // Display calculated estimate

    function displayEstimate(estimate) {

        estimateVehicle.textContent =
            estimate.year + " " +
            estimate.brand + " " +
            estimate.model;

        estimateMileage.textContent =
            estimate.mileage.toLocaleString("en-PK") + " km";

        estimateServices.innerHTML = "";

        estimate.services.forEach(function (service) {

            const row = document.createElement("div");

            row.className = "estimate-service-item";

            const name = document.createElement("span");

            name.textContent = service.name;

            const price = document.createElement("strong");

            price.textContent = formatPrice(service.total);

            row.appendChild(name);
            row.appendChild(price);

            estimateServices.appendChild(row);

        });

        partsTotal.textContent = formatPrice(estimate.parts);

        labourTotal.textContent = formatPrice(estimate.labour);

        grandTotal.textContent = formatPrice(estimate.total);

    }


    // Generate general maintenance suggestions

    function generateRecommendations(estimate) {

        recommendations.innerHTML = "";

        function addRecommendation(title, message) {

            const item = document.createElement("div");

            item.className = "recommendation-item";

            const heading = document.createElement("h4");

            heading.textContent = title;

            const paragraph = document.createElement("p");

            paragraph.textContent = message;

            item.appendChild(heading);
            item.appendChild(paragraph);

            recommendations.appendChild(item);

        }


        // Check mileage since last service

        if (estimate.lastService !== null) {

            const distance =
                estimate.mileage - estimate.lastService;

            addRecommendation(
                "Distance Since Last Service",
                "Your vehicle has travelled " +
                distance.toLocaleString("en-PK") +
                " km since its last recorded service."
            );

            if (distance >= 5000) {

                addRecommendation(
                    "Engine Oil and Filter Review",
                    "Check whether an oil and filter change is due according to your owner's manual."
                );

            }

        } else {

            addRecommendation(
                "Service History Unavailable",
                "Check previous service records before deciding which components require replacement."
            );

        }


        // General mileage-based reminders

        if (estimate.mileage >= 20000) {

            addRecommendation(
                "Air Filter and Brake Inspection",
                "Review the condition and service history of your air filter and braking components."
            );

        }

        if (estimate.mileage >= 40000) {

            addRecommendation(
                "Fluid and Component Review",
                "Check the manufacturer's schedule for coolant, spark plugs and transmission fluid."
            );

        }

        if (estimate.mileage >= 80000) {

            addRecommendation(
                "Comprehensive Vehicle Inspection",
                "Consider a professional inspection of suspension, belts, steering and other wear components."
            );

        }


        addRecommendation(
            "Manufacturer Service Schedule",
            "These are general reminders, not confirmed service requirements. Always follow your vehicle's official maintenance schedule."
        );

    }


    // Retrieve saved estimates

    function getHistory() {

        try {

            const history = JSON.parse(
                localStorage.getItem("torquexMaintenanceHistory")
            );

            return Array.isArray(history) ? history : [];

        } catch (error) {

            return [];

        }

    }


    // Save maintenance estimate

    saveButton.addEventListener("click", function () {

        if (!currentEstimate) return;

        const history = getHistory();

        const alreadySaved = history.some(function (item) {

            return item.id === currentEstimate.id;

        });

        if (alreadySaved) {

            showError("This estimate has already been saved.");

            return;

        }

        history.unshift(currentEstimate);

        try {

            localStorage.setItem(
                "torquexMaintenanceHistory",
                JSON.stringify(history)
            );

            errorMessage.style.color = "#28a745";

            errorMessage.textContent =
                "Maintenance estimate saved successfully!";

            saveButton.disabled = true;

            displayHistory();

        } catch (error) {

            showError("Unable to save estimate. Browser storage is unavailable.");

        }

    });


    // Display saved maintenance estimates

    function displayHistory() {

        const history = getHistory();

        historyList.innerHTML = "";

        if (history.length === 0) {

            historyList.innerHTML =
                "<p>No saved estimates yet.</p>";

            return;

        }

        history.forEach(function (estimate) {

            if (!estimate || !Array.isArray(estimate.services)) {

                return;

            }

            const item = document.createElement("div");

            item.className = "history-item";

            const heading = document.createElement("h4");

            heading.textContent =
                estimate.year + " " +
                estimate.brand + " " +
                estimate.model;

            const details = document.createElement("p");

            details.textContent =
                new Date(estimate.date).toLocaleDateString("en-PK") +
                " | " +
                Number(estimate.mileage).toLocaleString("en-PK") +
                " km | " +
                estimate.services.length +
                " services";

            const total = document.createElement("strong");

            total.textContent = formatPrice(estimate.total);

            total.style.color = "#e31b23";

            const removeButton = document.createElement("button");

            removeButton.type = "button";

            removeButton.className = "history-delete-btn";

            removeButton.textContent = "Delete Estimate";

            removeButton.addEventListener("click", function () {

                if (!confirm("Delete this saved estimate?")) return;

                const updatedHistory = getHistory().filter(
                    function (record) {

                        return record.id !== estimate.id;

                    }
                );

                try {

                    localStorage.setItem(
                        "torquexMaintenanceHistory",
                        JSON.stringify(updatedHistory)
                    );

                    if (
                        currentEstimate &&
                        currentEstimate.id === estimate.id
                    ) {

                        saveButton.disabled = false;

                    }

                    displayHistory();

                } catch (error) {

                    showError("Unable to delete estimate.");

                }

            });

            item.appendChild(heading);
            item.appendChild(details);
            item.appendChild(total);
            item.appendChild(removeButton);

            historyList.appendChild(item);

        });

    }


    // Print maintenance estimate

    printButton.addEventListener("click", function () {

        if (currentEstimate) {

            window.print();

        }

    });


    // Reset calculator

    form.addEventListener("reset", function () {

        setTimeout(function () {

            brand.value = "";

            updateModels();

            year.value = "";

            mileage.value = "";
            lastService.value = "";

            vehicleMessage.textContent =
                "Select your vehicle below.";

            vehicleMessage.style.color = "";

            errorMessage.textContent = "";

            clearEstimate();

        }, 0);

    });


    // Initialize Smart Garage

    updateModels();

    loadSavedVehicle();

    displayHistory();

    console.log("TorqueX Smart Garage loaded successfully.");

});

// ======================================
// SMART GARAGE PRODUCT INTEGRATION
// ======================================

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("maintenance-form");

    const productContainer = document.getElementById(
        "garage-recommended-products"
    );

    const cartMessage = document.getElementById(
        "garage-cart-message"
    );

    const saveButton = document.getElementById("save-estimate");

    const printButton = document.getElementById("print-estimate");

    if (!form || !productContainer || !cartMessage ||
        !saveButton || !printButton) return;


    // Existing TorqueX products

    const maintenanceProducts = {

        "brakes": {
            id: 2,
            name: "Ceramic Brake Pads",
            price: 8500,
            image: "assets/images/products/brake-pads.jpg",
            category: "Braking System"
        },

        "air-filter": {
            id: 7,
            name: "Performance Air Filter",
            price: 4500,
            image: "assets/images/products/air-filter.jpg",
            category: "Engine Performance"
        }

    };


    // Format product price

    function formatProductPrice(price) {

        return "Rs. " + price.toLocaleString("en-PK");

    }


    // Clear recommended products

    function clearProducts() {

        productContainer.innerHTML =
            '<p class="garage-empty-message">' +
            'Calculate a maintenance estimate to discover relevant products.' +
            '</p>';

        cartMessage.textContent = "";

    }


    // Add recommended product to existing cart

    function addGarageProduct(product, button) {

        try {

            let cart = JSON.parse(
                localStorage.getItem("torquexCart") || "[]"
            );

            if (!Array.isArray(cart)) {

                throw new Error("Invalid cart data.");

            }


            // Check whether product already exists

            const existingProduct = cart.find(function (item) {

                return String(item.id) === String(product.id);

            });


            if (existingProduct) {

                existingProduct.quantity =
                    Number(existingProduct.quantity) + 1;

            } else {

                cart.push({

                    id: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    quantity: 1

                });

            }


            // Save updated shopping cart

            localStorage.setItem(
                "torquexCart",
                JSON.stringify(cart)
            );


            // Update navigation cart counter

            const cartCount = document.getElementById("cart-count");

            const totalQuantity = cart.reduce(
                function (total, item) {

                    return total + Number(item.quantity || 0);

                }, 0
            );

            if (cartCount) {

                cartCount.textContent = totalQuantity;

            }


            // Display confirmation

            cartMessage.style.color = "#28a745";

            cartMessage.textContent =
                product.name + " added to your shopping cart.";


            button.innerHTML =
                '<i class="fas fa-check"></i> ADDED TO CART';

            button.style.background = "#28a745";

            button.disabled = true;


            setTimeout(function () {

                button.innerHTML =
                    '<i class="fas fa-shopping-cart"></i> ADD TO CART';

                button.style.background = "";

                button.disabled = false;

            }, 1200);


        } catch (error) {

            cartMessage.style.color = "#ff646b";

            cartMessage.textContent =
                "Unable to add product to cart.";

            console.error(error);

        }

    }


    // Display relevant products

    function displayRecommendedProducts() {

        productContainer.innerHTML = "";

        cartMessage.textContent = "";

        const selectedServices = document.querySelectorAll(
            ".service-checkbox:checked"
        );

        let matchedProducts = [];


        selectedServices.forEach(function (service) {

            if (Object.hasOwn(maintenanceProducts, service.value)) {

                matchedProducts.push(
                    maintenanceProducts[service.value]
                );

            }

        });


        // No matching products

        if (matchedProducts.length === 0) {

            productContainer.innerHTML =
                '<p class="garage-empty-message">' +
                'No matching products are currently available in our catalogue.' +
                '</p>';

            return;

        }


        // Create product cards

        matchedProducts.forEach(function (product) {

            const card = document.createElement("article");

            card.className = "garage-product-card";


            card.innerHTML = `

                <div class="garage-product-image">

                    <img src="${product.image}"
                         alt="${product.name}"
                         loading="lazy">

                </div>

                <div class="garage-product-info">

                    <span class="garage-product-category">
                        ${product.category}
                    </span>

                    <h3>${product.name}</h3>

                    <div class="garage-product-price">
                        ${formatProductPrice(product.price)}
                    </div>

                    <button type="button"
                            class="garage-add-cart">

                        <i class="fas fa-shopping-cart"></i>
                        ADD TO CART

                    </button>

                </div>

            `;


            // Handle missing product images

            const image = card.querySelector("img");

            image.addEventListener("error", function () {

                image.parentElement.innerHTML =
                    '<i class="fas fa-cogs"></i>';

            });


            // Connect Add to Cart button

            const button = card.querySelector(".garage-add-cart");

            button.addEventListener("click", function () {

                addGarageProduct(product, button);

            });


            productContainer.appendChild(card);

        });

    }


    // Display products after successful calculation

    form.addEventListener("submit", function () {

        if (!printButton.disabled) {

            displayRecommendedProducts();

        } else {

            clearProducts();

        }

    });


    // Clear products when calculator inputs change

    form.addEventListener("input", clearProducts);

    form.addEventListener("change", clearProducts);

    form.addEventListener("reset", clearProducts);


    console.log("Smart Garage product integration loaded.");

});
