document.addEventListener('DOMContentLoaded', function() {
    const trafficCanvas = document.getElementById('trafficChart');
    if (trafficCanvas) {
        new Chart(trafficCanvas, {
            type: 'line',
            data: {
                labels: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                datasets: [{
                    label: 'Congestion %',
                    data: [45, 42, 38, 35, 32, 28, 25],
                    borderColor: '#7c3aed',
                    backgroundColor: 'rgba(124, 58, 237, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#7c3aed',
                    pointBorderColor: 'white',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
    }
    
    const peakHoursCanvas = document.getElementById('peakHoursChart');
    if (peakHoursCanvas) {
        new Chart(peakHoursCanvas, {
            type: 'bar',
            data: {
                labels: ['6AM-8AM', '8AM-10AM', '10AM-12PM', '12PM-2PM', '2PM-4PM', '4PM-6PM', '6PM-8PM'],
                datasets: [{
                    label: 'Traffic Volume',
                    data: [35, 85, 55, 60, 65, 90, 70],
                    backgroundColor: '#7c3aed',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true
            }
        });
    }
});