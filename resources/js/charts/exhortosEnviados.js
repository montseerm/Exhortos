import Chart from "chart.js/auto";

const ctx = document.getElementById("exhortosEnviadosChart").getContext("2d");

var chartInstance = new Chart(ctx, {
    type: "bar",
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

Livewire.on("ExhortosEnviadosChart", (event) => {
    chartInstance.data = event.charData;
    chartInstance.update();
    chartInstance.resize();
});
