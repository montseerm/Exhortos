import Chart from "chart.js/auto";

document.addEventListener("DOMContentLoaded", function () {
    if (typeof exhortosEnviadosChart !== "undefined") {
        const ctx = document
            .getElementById("exhortosEnviadosChart")
            .getContext("2d");
        new Chart(ctx, {
            type: "doughnut",
            data: {
                labels: exhortosEnviadosChart.labels,
                datasets: [
                    {
                        label: "Exhortos Recibidos",
                        data: exhortosEnviadosChart.values,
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
