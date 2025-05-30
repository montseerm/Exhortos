import Chart from "chart.js/auto";

const ctx = document
    .getElementById("materiasRecibidasTotalChart")
    .getContext("2d");

var chartInstance = new Chart(ctx, {
    type: "pie",
    options: {
        responsive: true,
    },
});

Livewire.on("materiasRecibidasTotalChart", (event) => {
    chartInstance.data = event.charData;
    chartInstance.update();
    chartInstance.resize();
});
