// Asegúrate de que las variables están definidas antes de usarlas
if (typeof consumoMedio !== 'undefined' && typeof produccionFotovoltaica !== 'undefined') {

}

// Accede a las variables calculadas
if (typeof autoconsumidaDiaria !== 'undefined' && typeof importadaDiaria !== 'undefined' && typeof exportadaDiaria !== 'undefined') {

}

// Genera etiquetas de días
const etiquetasHoras = Array.from({ length: Object.keys(consumoMedio).length }, (_, i) => (i + 1).toString().padStart(2, '0'));
const etiquetasDias = Array.from({ length: Object.keys(importadaDiaria).length }, (_, i) => (i + 1).toString().padStart(2, '0'));

// Configuración del gráfico combinado
const ctxCombo = document.getElementById('comboChart').getContext('2d');
const comboChart = new Chart(ctxCombo, {
    type: 'bar',
    data: {
        labels: etiquetasHoras, // Etiquetas para el eje X
        datasets: [{
            label: 'Consumo Medio',
            data: consumoMedio,
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 1
        }, {
            label: 'Producción Fotovoltaica',
            data: produccionFotovoltaica,
            type: 'line',
            backgroundColor: 'rgba(255, 206, 86, 0.2)',
            borderColor: 'rgba(255, 206, 86, 1)',
            borderWidth: 1,
            fill: true // Sombreado
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top', // Posición de la leyenda
            },
            tooltip: {
                mode: 'index', // Mostrar ambos valores en tooltip
                intersect: false,
            },
        },
        scales: {
            x: {
                title: {
                    display: true,
                    text: 'Horas del Día',
                },
            },
            y: {
                title: {
                    display: true,
                    text: 'Energía (kWh)',
                },
                beginAtZero: true,
            },
        },
    },
});

// Configuración del gráfico de barras
const ctxBar = document.getElementById('barChart').getContext('2d');
const barChart = new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: etiquetasDias, // Etiquetas para el eje X
        datasets: [{
            label: 'Autoconsumida Diaria',
            data: Object.values(autoconsumidaDiaria),
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }, {
            label: 'Importada Diaria',
            data: Object.values(importadaDiaria),
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 1
        }, {
            label: 'Exportada Diaria',
            data: Object.values(exportadaDiaria).map(value => value * -1), // Convertir a negativo
            backgroundColor: 'rgba(153, 102, 255, 0.2)',
            borderColor: 'rgba(153, 102, 255, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top', // Posición de la leyenda
            },
            tooltip: {
                mode: 'index', // Mostrar ambos valores en tooltip
                intersect: false,
            },
        },
        scales: {
            x: {
                stacked: true, // Apilar las barras
                title: {
                    display: true,
                    text: 'Días del Mes',
                },
            },
            y: {
                stacked: true, // Apilar las barras
                title: {
                    display: true,
                    text: 'Energía (kWh)',
                },
                beginAtZero: true,
            },
        },
    },
})

window.addEventListener('resize', function() {
    comboChart.resize(); // Actualiza el tamaño del gráfico
    barChart.resize(); // Actualiza el tamaño del gráfico
});