
<!-- Vehicle Compatibility Finder -->

<section class="vehicle-finder">

    <div class="finder-container">

        <div class="finder-heading">

            <i class="fa-solid fa-car-side finder-icon"></i>

            <div>
                <span class="finder-label">
                    YOUR CAR. YOUR PERFORMANCE.
                </span>

                <h2>FIND YOUR PERFECT FIT.</h2>

                <p>
                    Select your vehicle to find the right
                    automotive parts.
                </p>
            </div>

        </div>

        <form id="vehicle-form">

            <div class="finder-fields">

                <div class="finder-field">

                    <label for="car-brand">
                        01. Manufacturer
                    </label>

                    <select id="car-brand" required>
                        <option value="">Select Brand</option>
                    </select>

                </div>

                <div class="finder-field">

                    <label for="car-model">
                        02. Vehicle Model
                    </label>

                    <select id="car-model" required disabled>
                        <option value="">Select Model</option>
                    </select>

                </div>

                <div class="finder-field">

                    <label for="car-year">
                        03. Manufacturing Year
                    </label>

                    <select id="car-year" required>
                        <option value="">Select Year</option>
                    </select>

                </div>

                <button type="submit" class="finder-button">

                    <i class="fa-solid fa-magnifying-glass"></i>
                    FIND MY PARTS

                </button>

            </div>

            <p id="finder-message" role="status"></p>

        </form>

        <div class="finder-footer">

            <i class="fa-solid fa-shield-halved"></i>

            Vehicle-specific product search

        </div>

    </div>

</section>
