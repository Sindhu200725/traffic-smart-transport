const API_BASE = window.APP_CONFIG ? window.APP_CONFIG.API_BASE_URL : 'https://api.trafficsmart.com/v1';

async function fetchTrafficData() {
    try {
        const response = await fetch('../data/traffic-data.json');
        if (!response.ok) {
            throw new Error('Failed to fetch traffic data');
        }
        const data = await response.json();
        return data;
    } catch (error) {
        console.error('API Error:', error);
        return null;
    }
}

async function submitContactForm(formData) {
    console.log('Submitting form to:', API_BASE);
    return new Promise((resolve) => {
        setTimeout(() => {
            resolve({ success: true, message: 'Form submitted successfully' });
        }, 1000);
    });
}

async function generateReport(reportType, dateRange) {
    console.log(`Generating ${reportType} report for ${dateRange}`);
    return new Promise((resolve) => {
        setTimeout(() => {
            resolve({ success: true, downloadUrl: '#', message: 'Report ready' });
        }, 2000);
    });
}

if (document.getElementById('data-grid')) {
    fetchTrafficData().then(data => {
        if (data && data.sensors) {
            const grid = document.getElementById('data-grid');
            if (grid) {
                grid.innerHTML = data.sensors.map(sensor => `
                    <div class="data-card">
                        <h4>Sensor #${sensor.id} - ${sensor.location}</h4>
                        <p>Traffic Density: <strong>${sensor.density}%</strong></p>
                        <p>Last Updated: ${new Date(data.timestamp).toLocaleString()}</p>
                    </div>
                `).join('');
            }
        }
    });
}

window.api = {
    fetchTrafficData,
    submitContactForm,
    generateReport
};