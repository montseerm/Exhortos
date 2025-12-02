import Chart from "chart.js/auto";

const ctx = document.getElementById("ExhortosPorEstadoChart").getContext("2d");

var chartInstance = new Chart(ctx, {
    type: "bar",
    options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: "y",
        scales: {
            x: {
                type: "logarithmic",
                min: 1,
                grid: {
                    display: false,
                },
                ticks: {
                    display: false,
                },
            },
            y: {
                grid: { display: false },
            },
        },
    },
});

Livewire.on("ExhortosPorEstadoChart", (event) => {
    chartInstance.data = event.charData;
    chartInstance.update();
    chartInstance.resize();
});
