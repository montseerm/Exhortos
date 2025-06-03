import Chart from "chart.js/auto";

const ctx = document.getElementById("materiasRecibidasChart").getContext("2d");

var chartInstance = new Chart(ctx, {
    type: "line",
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
            },
        },
    },
});

Livewire.on("materiasRecibidasChart", (event) => {
    chartInstance.data = event.charData;
    chartInstance.update();
    chartInstance.resize();
});
