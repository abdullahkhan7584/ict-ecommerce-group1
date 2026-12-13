
// =====================================
// TORQUEX FOOTER FUNCTIONALITY
// =====================================

document.addEventListener("DOMContentLoaded", function () {

    const backToTop = document.getElementById("back-to-top");

    // Check if button exists

    if (!backToTop) {
        return;
    }


    // Show button after scrolling

    function updateBackToTop() {

        backToTop.hidden = window.scrollY <= 400;

    }


    window.addEventListener(
        "scroll",
        updateBackToTop,
        { passive: true }
    );


    // Scroll to top when clicked

    backToTop.addEventListener("click", function () {

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        window.scrollTo({

            top: 0,

            behavior: reducedMotion ? "instant" : "smooth"

        });

    });


    // Check initial scroll position

    updateBackToTop();

});
