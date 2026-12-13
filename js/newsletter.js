
// =====================================
// TORQUEX NEWSLETTER SYSTEM
// =====================================

document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("newsletter-form");

    const emailInput = document.getElementById("newsletter-email");

    const submitButton = document.getElementById("newsletter-submit");

    const messageBox = document.getElementById("newsletter-message");


    // Stop if newsletter section does not exist

    if (!form || !emailInput || !submitButton || !messageBox) {
        return;
    }


    // Display success or error message

    function showMessage(message, type) {

        messageBox.textContent = message;

        messageBox.className = "newsletter-message " + type;

    }


    // Clear previous messages when typing

    emailInput.addEventListener("input", function () {

        messageBox.textContent = "";

        messageBox.className = "newsletter-message";

        emailInput.removeAttribute("aria-invalid");

    });


    // Handle subscription form

    form.addEventListener("submit", async function (event) {

        event.preventDefault();


        const email = emailInput.value.trim();

        emailInput.value = email;


        // Check empty input

        if (email === "") {

            showMessage(
                "Please enter your email address.",
                "error"
            );

            emailInput.setAttribute("aria-invalid", "true");

            emailInput.focus();

            return;

        }


        // Validate email format

        if (!emailInput.validity.valid) {

            showMessage(
                "Please enter a valid email address.",
                "error"
            );

            emailInput.setAttribute("aria-invalid", "true");

            emailInput.focus();

            return;

        }


        // Disable button during request

        submitButton.disabled = true;

        emailInput.readOnly = true;

        submitButton.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> SUBSCRIBING...';


        try {

            // Prepare form data

            const formData = new FormData();

            formData.append("email", email);


            // Send request to PHP backend

            const response = await fetch("api/subscribe.php", {

                method: "POST",

                body: formData

            });


            // Read JSON response

            const result = await response.json();


            // Check subscription result

            if (response.ok && result.success === true) {

                showMessage(result.message, "success");

                form.reset();

            } else {

                showMessage(
                    result.message || "Subscription failed.",
                    "error"
                );

            }

        } catch (error) {

            showMessage(
                "Unable to connect to the server. Please try again.",
                "error"
            );

        } finally {

            // Restore button

            submitButton.disabled = false;

            emailInput.readOnly = false;

            submitButton.innerHTML =
                'SUBSCRIBE <i class="fas fa-arrow-right"></i>';

        }

    });

});
