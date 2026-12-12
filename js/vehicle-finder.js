
// TorqueX Vehicle Compatibility Finder

document.addEventListener("DOMContentLoaded", function () {

    // Available manufacturers and models

    const vehicleData = {

        "Toyota": [
            "Corolla", "Yaris", "Fortuner",
            "Hilux", "Prius", "Land Cruiser"
        ],

        "Honda": [
            "Civic", "City", "BR-V", "HR-V", "Accord"
        ],

        "Suzuki": [
            "Alto", "Swift", "Cultus",
            "Wagon R", "Every"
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

        "MG": [
            "HS", "ZS", "MG4"
        ],

        "Changan": [
            "Alsvin", "Oshan X7"
        ],

        "Haval": [
            "H6", "Jolion"
        ]

    };


    // Access HTML elements

    const brandSelect = document.getElementById("car-brand");
    const modelSelect = document.getElementById("car-model");
    const yearSelect = document.getElementById("car-year");
    const vehicleForm = document.getElementById("vehicle-form");
    const finderMessage = document.getElementById("finder-message");


    // Check whether HTML elements exist

    if (
        !brandSelect ||
        !modelSelect ||
        !yearSelect ||
        !vehicleForm ||
        !finderMessage
    ) {

        console.error("Vehicle Finder: Required HTML elements are missing.");

        return;

    }


    // Add manufacturers to dropdown

    brandSelect.innerHTML =
        '<option value="">Select Brand</option>';

    Object.keys(vehicleData).sort().forEach(function (brand) {

        const option = document.createElement("option");

        option.value = brand;
        option.textContent = brand;

        brandSelect.appendChild(option);

    });


    // Add manufacturing years

    const currentYear = new Date().getFullYear();

    yearSelect.innerHTML =
        '<option value="">Select Year</option>';

    for (let year = currentYear; year >= 2000; year--) {

        const option = document.createElement("option");

        option.value = year;
        option.textContent = year;

        yearSelect.appendChild(option);

    }


    // Update models according to selected manufacturer

    function updateModels() {

        const selectedBrand = brandSelect.value;

        modelSelect.innerHTML =
            '<option value="">Select Model</option>';

        finderMessage.textContent = "";

        if (!Object.hasOwn(vehicleData, selectedBrand)) {

            modelSelect.disabled = true;

            return;

        }

        modelSelect.disabled = false;

        vehicleData[selectedBrand].forEach(function (model) {

            const option = document.createElement("option");

            option.value = model;
            option.textContent = model;

            modelSelect.appendChild(option);

        });

    }


    // Detect manufacturer change

    brandSelect.addEventListener("change", updateModels);


    // Clear previous messages

    modelSelect.addEventListener("change", function () {

        finderMessage.textContent = "";

    });

    yearSelect.addEventListener("change", function () {

        finderMessage.textContent = "";

    });


    // Handle Find My Parts button

    vehicleForm.addEventListener("submit", function (event) {

        event.preventDefault();

        const brand = brandSelect.value;
        const model = modelSelect.value;
        const year = yearSelect.value;


        // Validate selected vehicle

        if (!brand || !model || !year) {

            finderMessage.style.color = "#e31b23";

            finderMessage.textContent =
                "Please select all vehicle details.";

            return;

        }


        // Store selected vehicle

        const selectedVehicle = {

            brand: brand,
            model: model,
            year: year

        };


        try {

            localStorage.setItem(
                "torquexVehicle",
                JSON.stringify(selectedVehicle)
            );

            finderMessage.style.color = "#28a745";

            finderMessage.textContent =
                "Vehicle saved successfully: " +
                year + " " + brand + " " + model +
                ". Product matching will be available soon.";

        } catch (error) {

            finderMessage.style.color = "#e31b23";

            finderMessage.textContent =
                "Unable to save vehicle. Browser storage unavailable.";

            console.error(error);

        }

    });


    // Restore previously selected vehicle

    updateModels();

    try {

        const savedVehicle = JSON.parse(
            localStorage.getItem("torquexVehicle")
        );

        if (
            savedVehicle &&
            Object.hasOwn(vehicleData, savedVehicle.brand) &&
            vehicleData[savedVehicle.brand].includes(savedVehicle.model) &&
            Number.isInteger(Number(savedVehicle.year)) &&
            Number(savedVehicle.year) >= 2000 &&
            Number(savedVehicle.year) <= currentYear
        ) {

            brandSelect.value = savedVehicle.brand;

            updateModels();

            modelSelect.value = savedVehicle.model;

            yearSelect.value = savedVehicle.year;

        }

    } catch (error) {

        console.error("Unable to restore saved vehicle.");

    }


    console.log("TorqueX Vehicle Finder loaded successfully.");

});
