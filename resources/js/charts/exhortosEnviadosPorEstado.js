import Chart from "chart.js/auto";

document.addEventListener("DOMContentLoaded", function () {
    if (typeof exhortosEnviadosPorEstadoChart !== "undefined") {
        const ctx = document
            .getElementById("exhortosEnviadosPorEstadoChart")
            .getContext("2d");
        new Chart(ctx, {
            type: "bar",
            data: {
                labels: exhortosEnviadosPorEstadoChart.labels,
                datasets: [
                    {
                        label: "Exhortos Enviados",
                        data: exhortosEnviadosPorEstadoChart.values,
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
