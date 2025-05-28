import Chart from "chart.js/auto";

const ctx = document
    .getElementById("exhortosEnviadosPorEstadoChart")
    .getContext("2d");

var chartInstance = new Chart(ctx, {
    type: "bar",
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
            },
        },
    },
});

Livewire.on("exhortosEnviadosPorEstadoChart", (event) => {
    chartInstance.data = event.charData;
    chartInstance.update();
    chartInstance.resize();
});
