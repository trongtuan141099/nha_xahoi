'use strict';

const canvas = document.querySelector('#traffic-chart');
if (canvas && window.Chart) {
    const values = JSON.parse(document.querySelector('#traffic-data').textContent);
    canvas.parentElement.hidden = false;
    new Chart(canvas, {
        type: 'line',
        data: {
            labels: values.map(day => day.date),
            datasets: [
                { label: 'Lượt xem trang', data: values.map(day => day.views), borderColor: '#0F4C81' },
                { label: 'Khách duy nhất', data: values.map(day => day.visitors), borderColor: '#059669' }
            ]
        },
        options: {
            animation: false, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
}
