// ==== CHART (Chart.js) ====

function loadProgressChart(labels, data) {
    const canvas = document.getElementById("progressChart");
    if (!canvas) return;

    const ctx = canvas.getContext("2d");

    new Chart(ctx, {
        type: "bar",
        data: {
            labels: labels,
            datasets: [{
                label: "Habits Completed",
                data: data,
                backgroundColor: "rgba(139, 92, 246, 0.75)",
                borderColor: "#8b5cf6",
                borderWidth: 1.5,
                borderRadius: 8,
                hoverBackgroundColor: "#7c3aed"
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: "#1e1b4b",
                    titleColor: "#ffffff",
                    bodyColor: "#ffffff",
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        color: "#5c5770"
                    },
                    grid: {
                        color: "rgba(221, 214, 254, 0.45)"
                    }
                },
                x: {
                    ticks: {
                        color: "#5c5770",
                        font: {
                            weight: 500
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}
