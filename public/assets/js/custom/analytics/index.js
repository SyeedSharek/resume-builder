/*
===========================================
ANALYTICS PAGE SCRIPTS
===========================================

TABLE OF CONTENTS:
1. Chart Initialization
2. Period Filter Handlers
3. Chart Data Update Functions
4. Modal Functions

===========================================
*/

/* ===========================================
   1. CHART INITIALIZATION
   =========================================== */

// Trends Chart
const ctx = document.getElementById('trendsChart').getContext('2d');
const trendsChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            label: 'Views',
            data: [12, 19, 8, 15, 22, 18, 25],
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            tension: 0.4
        }, {
            label: 'Downloads',
            data: [3, 5, 2, 4, 7, 5, 8],
            borderColor: '#198754',
            backgroundColor: 'rgba(25, 135, 84, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

/* ===========================================
   2. PERIOD FILTER HANDLERS
   =========================================== */

// Period filter
document.querySelectorAll('[data-period]').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('[data-period]').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        // Update chart data based on period
        updateChartData(this.dataset.period);
    });
});

/* ===========================================
   3. CHART DATA UPDATE FUNCTIONS
   =========================================== */

function updateChartData(period) {
    // Simulate data update based on period
    const data = {
        '7': {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            views: [12, 19, 8, 15, 22, 18, 25],
            downloads: [3, 5, 2, 4, 7, 5, 8]
        },
        '30': {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            views: [85, 92, 78, 105],
            downloads: [22, 28, 19, 35]
        },
        '90': {
            labels: ['Month 1', 'Month 2', 'Month 3'],
            views: [320, 285, 410],
            downloads: [85, 72, 98]
        }
    };
    
    trendsChart.data.labels = data[period].labels;
    trendsChart.data.datasets[0].data = data[period].views;
    trendsChart.data.datasets[1].data = data[period].downloads;
    trendsChart.update();
}

/* ===========================================
   4. MODAL FUNCTIONS
   =========================================== */

function showInsights(resumeId) {
    const modal = new bootstrap.Modal(document.getElementById('insightsModal'));
    modal.show();
    
    // Simulate AI insights loading
    setTimeout(() => {
        document.getElementById('insightsContent').innerHTML = `
            <div class="alert alert-info">
                <h6><i class="bi bi-info-circle me-2"></i>Performance Insights</h6>
                <ul class="mb-0">
                    <li>Your resume has a strong ATS compatibility score</li>
                    <li>Consider adding more quantified achievements</li>
                    <li>Skills section could benefit from industry keywords</li>
                    <li>Recent views increased by 15% this week</li>
                </ul>
            </div>
            <div class="alert alert-success">
                <h6><i class="bi bi-check-circle me-2"></i>Recommendations</h6>
                <ul class="mb-0">
                    <li>Add 2-3 more technical skills relevant to your target role</li>
                    <li>Include metrics in your work experience bullets</li>
                    <li>Update your summary to include trending keywords</li>
                </ul>
            </div>
        `;
    }, 1500);
}