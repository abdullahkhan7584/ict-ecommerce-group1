
document.addEventListener("DOMContentLoaded", function () {

    // Admin clock

    const clock = document.getElementById("admin-clock");

    function updateClock() {

        if (!clock) return;

        clock.textContent = new Date().toLocaleString(
            "en-PK",
            {
                day: "numeric",
                month: "short",
                year: "numeric",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit"
            }
        );

    }

    updateClock();

    setInterval(updateClock, 1000);

    // Mobile sidebar

    const menu = document.getElementById("admin-menu-toggle");
    const sidebar = document.getElementById("admin-sidebar");

    if (menu && sidebar) {

        function closeSidebar() {

            sidebar.classList.remove("open");

            menu.setAttribute("aria-expanded", "false");

        }

        menu.addEventListener("click", function () {

            const opened = sidebar.classList.toggle("open");

            menu.setAttribute(
                "aria-expanded",
                String(opened)
            );

        });

        document.addEventListener("click", function (event) {

            if (
                sidebar.classList.contains("open") &&
                !sidebar.contains(event.target) &&
                !menu.contains(event.target)
            ) {

                closeSidebar();

            }

        });

        document.addEventListener("keydown", function (event) {

            if (event.key === "Escape") {

                closeSidebar();

            }

        });

    }

    // Load chart data

    const chartData = document.getElementById("admin-chart-data");

    if (!chartData) return;

    function chartMessage(canvas, message) {

        if (!canvas) return;

        const element = document.createElement("div");

        element.className = "admin-chart-empty";

        element.textContent = message;

        canvas.replaceWith(element);

    }

    const revenueCanvas = document.getElementById("revenue-chart");
    const ordersCanvas = document.getElementById("orders-chart");

    if (typeof Chart === "undefined") {

        chartMessage(
            revenueCanvas,
            "Chart library unavailable. Check your internet connection."
        );

        chartMessage(
            ordersCanvas,
            "Chart library unavailable."
        );

        return;

    }

    let data;

    try {

        data = JSON.parse(chartData.textContent);

    } catch (error) {

        console.error("Invalid chart data.", error);

        return;

    }

    Chart.defaults.color = "#92929d";

    Chart.defaults.font.family = "Inter, sans-serif";

    // Revenue line chart

    if (revenueCanvas) {

        const context = revenueCanvas.getContext("2d");

        const gradient = context.createLinearGradient(
            0, 0, 0, 280
        );

        gradient.addColorStop(0, "rgba(227, 27, 35, 0.35)");
        gradient.addColorStop(1, "rgba(227, 27, 35, 0)");

        new Chart(revenueCanvas, {

            type: "line",

            data: {

                labels: data.revenueLabels,

                datasets: [{

                    label: "Revenue (Rs.)",

                    data: data.revenueValues,

                    borderColor: "#e31b23",

                    backgroundColor: gradient,

                    borderWidth: 3,

                    fill: true,

                    tension: 0.35,

                    pointRadius: 4,

                    pointBackgroundColor: "#e31b23"

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        display: false

                    },

                    tooltip: {

                        callbacks: {

                            label: function (context) {

                                return "Rs. " +
                                    Number(context.raw)
                                    .toLocaleString("en-PK");

                            }

                        }

                    }

                },

                scales: {

                    x: {

                        grid: {

                            display: false

                        }

                    },

                    y: {

                        beginAtZero: true,

                        grid: {

                            color: "#29292f"

                        },

                        ticks: {

                            callback: function (value) {

                                return "Rs. " +
                                    Number(value)
                                    .toLocaleString("en-PK");

                            }

                        }

                    }

                }

            }

        });

    }

    // Order status doughnut chart

    if (ordersCanvas) {

        const totalOrders = data.statusValues.reduce(
            (total, value) => total + Number(value),
            0
        );

        if (totalOrders === 0) {

            chartMessage(
                ordersCanvas,
                "No orders available. Order statistics will appear here."
            );

        } else {

            new Chart(ordersCanvas, {

                type: "doughnut",

                data: {

                    labels: data.statusLabels,

                    datasets: [{

                        data: data.statusValues,

                        backgroundColor: [

                            "#ffb547",
                            "#8b5cf6",
                            "#3b82f6",
                            "#06b6d4",
                            "#35c76f",
                            "#e31b23"

                        ],

                        borderColor: "#141417",

                        borderWidth: 4,

                        hoverOffset: 8

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    cutout: "70%",

                    plugins: {

                        legend: {

                            position: "bottom",

                            labels: {

                                padding: 15,

                                usePointStyle: true,

                                font: {

                                    size: 10

                                }

                            }

                        }

                    }

                }

            });

        }

    }

});
