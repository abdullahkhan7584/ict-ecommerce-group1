
document.addEventListener("DOMContentLoaded", function () {

    // Show and hide passwords

    document.querySelectorAll(".toggle-password")
        .forEach(function (button) {

            button.addEventListener("click", function () {

                const input = document.getElementById(
                    button.dataset.target
                );

                if (!input) return;

                const visible = input.type === "password";

                input.type = visible ? "text" : "password";

                button.querySelector("i").className = visible
                    ? "fa-regular fa-eye-slash"
                    : "fa-regular fa-eye";

                button.setAttribute(
                    "aria-label",
                    visible ? "Hide password" : "Show password"
                );

            });

        });

    // Password strength indicator

    const password = document.getElementById("password");
    const confirm = document.getElementById("confirm-password");
    const bar = document.getElementById("strength-bar");
    const text = document.getElementById("strength-text");

    if (password && bar && text) {

        password.addEventListener("input", function () {

            const value = password.value;

            let score = 0;

            if (value.length >= 8) score++;
            if (value.length >= 12) score++;
            if (/[A-Z]/.test(value) &&
                /[a-z]/.test(value)) score++;

            if (/[0-9]/.test(value)) score++;
            if (/[^A-Za-z0-9]/.test(value)) score++;

            if (value.length < 8) {
                score = Math.min(score, 1);
            }

            bar.style.width = (score * 20) + "%";

            if (!value) {

                bar.style.width = "0%";
                text.textContent = "Use at least 8 characters.";

            } else if (score <= 2) {

                bar.style.background = "#e31b23";
                text.textContent = "Weak password";

            } else if (score <= 3) {

                bar.style.background = "#f5a623";
                text.textContent = "Moderate password";

            } else {

                bar.style.background = "#35c76f";
                text.textContent = "Better password composition";

            }

        });

    }

    // Confirm password validation

    if (password && confirm) {

        function checkPasswords() {

            confirm.setCustomValidity(
                password.value !== confirm.value
                    ? "Passwords do not match."
                    : ""
            );

        }

        password.addEventListener("input", checkPasswords);
        confirm.addEventListener("input", checkPasswords);

    }

});
