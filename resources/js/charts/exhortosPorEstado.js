import Chart from "chart.js/auto";

const ctx = document.getElementById("ExhortosPorEstadoChart").getContext("2d");

var chartInstance = new Chart(ctx, {
    type: "bar",
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: "y",
        scales: {
            y: { beginAtZero: true },
            x: { stacked: false },
        },
    },
});

Livewire.on("ExhortosPorEstadoChart", (event) => {
    chartInstance.data = event.charData;
    chartInstance.update();
    chartInstance.resize();
});
