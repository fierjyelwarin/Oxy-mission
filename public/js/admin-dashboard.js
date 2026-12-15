document.addEventListener('DOMContentLoaded', () => {
    const data = window.oxyChartData;
    if (!data) return;

    const mainCtx = document.getElementById('mainAreaChart').getContext('2d');
    const orangeGradient = mainCtx.createLinearGradient(0, 0, 0, 280);
    orangeGradient.addColorStop(0, 'rgba(245, 158, 11, 0.35)');
    orangeGradient.addColorStop(1, 'rgba(245, 158, 11, 0.0)');

    const highlightCallout = {
        id: 'highlightCallout',
        afterDatasetsDraw(chart) {
            const { ctx } = chart;
            const meta = chart.getDatasetMeta(0);
            const point = meta.data[5];
            if (!point) return;

            const boxW = 112, boxH = 44;
            const x = point.x - boxW / 2;
            const y = point.y - boxH - 14;

            ctx.save();
            ctx.fillStyle = '#ffffff';
            ctx.beginPath();
            ctx.roundRect(x, y, boxW, boxH, 8);
            ctx.fill();

            ctx.fillStyle = '#0b0b0c';
            ctx.font = '700 11px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('9.45K Scans', x + 8, y + 19);

            ctx.fillStyle = '#10b981';
            ctx.font = '600 9px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('+32%', x + 78, y + 19);

            ctx.fillStyle = '#71717a';
            ctx.font = '500 9px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('Vuforia Book B5', x + 8, y + 34);
            ctx.restore();
        }
    };

    new Chart(mainCtx, {
        type: 'line',
        data: {
            labels: data.months,
            datasets: [
                {
                    label: 'Vuforia Marker Scans',
                    data: data.arScans,
                    borderColor: '#f59e0b',
                    backgroundColor: orangeGradient,
                    borderWidth: 2.5,
                    tension: 0.42,
                    fill: true,
                    pointRadius: [0, 0, 0, 0, 0, 5, 0, 0, 0, 0, 0, 0],
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#f59e0b',
                    pointBorderWidth: 3
                },
                {
                    label: 'Branching Story Completed',
                    data: data.quizCompletions,
                    borderColor: '#fde68a',
                    borderWidth: 1.5,
                    tension: 0.42,
                    fill: false,
                    pointRadius: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#71717a', font: { size: 11 } } },
                y: {
                    grid: { color: '#1f1f23' },
                    ticks: { color: '#71717a', font: { size: 11 }, callback: (val) => val + '0' }
                }
            }
        },
        plugins: [highlightCallout]
    });

    new Chart(document.getElementById('profitBarChart'), {
        type: 'bar',
        data: {
            labels: data.hourlyBars.map((_, i) => i),
            datasets: [{
                data: data.hourlyBars,
                backgroundColor: data.hourlyBars.map((_, i) => i % 2 === 0 ? '#f59e0b' : '#fde68a'),
                borderRadius: 3,
                barThickness: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { display: false }, y: { display: false } }
        }
    });

    new Chart(document.getElementById('sessionLineChart'), {
        type: 'line',
        data: {
            labels: data.sessionLine.map((_, i) => i),
            datasets: [{
                data: data.sessionLine,
                borderColor: '#f59e0b',
                borderWidth: 1.8,
                tension: 0.2,
                pointRadius: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { display: false }, y: { display: false } }
        }
    });
});