// TorqueX shared website functionality

document.addEventListener("DOMContentLoaded", function () {

    // Prevent dragging website images

    document.querySelectorAll("img").forEach(function (image) {

        image.setAttribute("draggable", "false");

    });

    // Disable autocomplete for search fields

    document.querySelectorAll('input[type="search"]')
        .forEach(function (input) {

            input.setAttribute("autocomplete", "off");

        });

});