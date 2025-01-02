import Chart from "chart.js/auto";

document.addEventListener("DOMContentLoaded", function () {
    if (typeof exhortosRecibidosChart !== "undefined") {
        const ctx = document
            .getElementById("exhortosRecibidosChart")
            .getContext("2d");
        new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: exhortosRecibidosChart.labels,
                datasets: [
                    {
                        label: "Total",
                        data: exhortosRecibidosChart.values,
                        backgroundColor: [
                            "rgb(54, 162, 235)",
                            "rgb(255, 99, 132)",
                        ],
                        hoverOffset: 4,
                    },
                ],
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                    },
                },
            },
        });
    }
});
