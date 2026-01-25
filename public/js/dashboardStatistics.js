import {colors} from './colors.js';

document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('casesChart');
    if (!ctx) return;

    const openCases = parseInt(ctx.dataset.open, 10);
    const closedCases = parseInt(ctx.dataset.closed, 10);
    const pendingCases = parseInt(ctx.dataset.pending, 10);

    const data = {
        labels: ['Cerrados este Mes', 'Abiertos', 'Pendientes'],
        datasets: [{
            label: 'Casos',
            data: [closedCases, openCases, pendingCases],
            backgroundColor: [
                colors.Maroon,
                colors.SteelAzure,
                colors.PowderBlue
            ],
            borderColor: [
                'rgba(128,20,0,0.2)',   // Maroon más suave
                'rgba(32,90,123,0.2)', // Steel Azure más suave
                'rgba(31,60,55,0.2)'   // Jet Black más suave
            ],
            borderWidth: 6,      // borde fino
            borderRadius: 4,     // bordes ligeramente redondeados
            spacing: 1,          // menos hueco entre los sectores
            hoverOffset: 8     // pequeño “pop” al pasar el mouse
        }]
    };

    const config = {
        type: 'pie',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: "black",
                        font: {
                            size: 14,
                            weight: '700'
                        },
                        usePointStyle: true, // puntos circulares en lugar de cajas
                        padding: 20
                    }
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: 'rgba(0,0,0,0.85)',
                    titleFont: {size: 16, weight: '750'},
                    bodyFont: {size: 12},
                    padding: 10
                }
            },
            layout: {
                padding: 10
            },
            elements: {
                arc: {
                    borderJoinStyle: 'round'
                }
            }
        }
    };

    new Chart(ctx, config);
});