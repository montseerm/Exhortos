import Chart from "chart.js/auto";

document.addEventListener("DOMContentLoaded", function () {
    if (typeof exhortosRecibidosPorEstadoChart !== "undefined") {
        const ctx = document
            .getElementById("exhortosRecibidosPorEstadoChart")
            .getContext("2d");
        new Chart(ctx, {
            type: "bar",
            data: {
                labels: exhortosRecibidosPorEstadoChart.labels,
                datasets: [
                    {
                        label: "Exhortos Recibidos",
                        data: exhortosRecibidosPorEstadoChart.values,
                        backgroundColor: [
                            "rgb(54, 162, 235)",
                            "rgb(255, 99, 132)",
                            "rgb(75, 192, 192)",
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
