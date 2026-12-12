
// Select slider elements

const slider = document.querySelector(".hero-slider");
const slides = document.querySelectorAll(".hero-slide");
const dots = document.querySelectorAll(".dot");

const nextButton = document.getElementById("next-slide");
const prevButton = document.getElementById("prev-slide");
const pauseButton = document.getElementById("pause-slider");
const slideCounter = document.getElementById("current-slide");

let currentSlide = 0;
let slideTimer;
let isPaused = window.matchMedia(
    "(prefers-reduced-motion: reduce)"
).matches;


// Display the selected slide

function showSlide(index) {

    if (index >= slides.length) {
        index = 0;
    }

    if (index < 0) {
        index = slides.length - 1;
    }

    slides.forEach(function (slide) {
        slide.classList.remove("active");
        slide.inert = true;
    });

    dots.forEach(function (dot) {
        dot.classList.remove("active");
        dot.setAttribute("aria-pressed", "false");
    });

    currentSlide = index;

    slides[currentSlide].classList.add("active");
    slides[currentSlide].inert = false;

    dots[currentSlide].classList.add("active");
    dots[currentSlide].setAttribute("aria-pressed", "true");

    slideCounter.textContent =
        String(currentSlide + 1).padStart(2, "0");
}


// Move to the next slide

function nextSlide() {
    showSlide(currentSlide + 1);
}


// Move to the previous slide

function previousSlide() {
    showSlide(currentSlide - 1);
}


// Automatic slideshow

function startSlider() {

    clearInterval(slideTimer);

    if (!isPaused) {
        slideTimer = setInterval(nextSlide, 5000);
    }
}


// Update pause button

function updatePauseButton() {

    pauseButton.innerHTML = isPaused
        ? '<i class="fa-solid fa-play"></i>'
        : '<i class="fa-solid fa-pause"></i>';

    pauseButton.setAttribute(
        "aria-label",
        isPaused ? "Play slideshow" : "Pause slideshow"
    );
}


// Next button

nextButton.addEventListener("click", function () {

    nextSlide();
    startSlider();

});


// Previous button

prevButton.addEventListener("click", function () {

    previousSlide();
    startSlider();

});


// Clickable slide indicators

dots.forEach(function (dot, index) {

    dot.addEventListener("click", function () {

        showSlide(index);
        startSlider();

    });

});


// Pause and play button

pauseButton.addEventListener("click", function () {

    isPaused = !isPaused;

    updatePauseButton();
    startSlider();

});


// Pause when the mouse enters the slider

slider.addEventListener("mouseenter", function () {

    clearInterval(slideTimer);

});


// Resume when the mouse leaves

slider.addEventListener("mouseleave", function () {

    startSlider();

});


// Pause automatic transitions during keyboard navigation

slider.addEventListener("focusin", function () {

    isPaused = true;

    clearInterval(slideTimer);
    updatePauseButton();

});


// Initialize the slider

showSlide(0);
updatePauseButton();
startSlider();
