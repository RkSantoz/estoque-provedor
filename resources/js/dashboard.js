document.addEventListener('DOMContentLoaded', function () {
    var chartComparativo = document.getElementById('chartComparativo');
    var chartReceitasDia = document.getElementById('chartReceitasDia');

    if (chartComparativo) {
        var labels1 = JSON.parse(chartComparativo.dataset.labels || '[]');
        var dataR = JSON.parse(chartComparativo.dataset.receitas || '[]');
        var dataG = JSON.parse(chartComparativo.dataset.gastos || '[]');

        new Chart(chartComparativo, {
            type: 'bar',
            data: {
                labels: labels1,
                datasets: [
                    { label: 'Receitas', data: dataR, backgroundColor: '#10B981' },
                    { label: 'Gastos', data: dataG, backgroundColor: '#EF4444' }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    if (chartReceitasDia) {
        var labels2 = JSON.parse(chartReceitasDia.dataset.labels || '[]');
        var dataD = JSON.parse(chartReceitasDia.dataset.receitas || '[]');

        new Chart(chartReceitasDia, {
            type: 'bar',
            data: {
                labels: labels2,
                datasets: [{ label: 'Receitas', data: dataD, backgroundColor: '#60A5FA' }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    }
});