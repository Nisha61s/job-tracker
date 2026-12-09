fetch('api/dashboard_stats.php')
    .then(function (response) {
        if (!response.ok) {
            throw new Error('Request failed');
        }
        return response.json();
    })
    .then(function (data) {
        document.getElementById('statTotal').textContent = data.total;
        document.getElementById('statResponse').textContent = data.response_rate + '%';
        document.getElementById('statInterview').textContent = data.status.interview;
        document.getElementById('statOffer').textContent = data.status.offer;

        // Doughnut chart: status breakdown
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Applied', 'Interview', 'Offer', 'Rejected'],
                datasets: [{
                    data: [
                        data.status.applied,
                        data.status.interview,
                        data.status.offer,
                        data.status.rejected
                    ],
                    backgroundColor: ['#1976d2', '#f9a825', '#2e7d32', '#c62828']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });

        // Bar chart: applications per week
        new Chart(document.getElementById('weeklyChart'), {
            type: 'bar',
            data: {
                labels: data.weekly.map(function (row) { return 'Week of ' + row.week_start; }),
                datasets: [{
                    label: 'Applications',
                    data: data.weekly.map(function (row) { return Number(row.total); }),
                    backgroundColor: '#1f3a5f'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                plugins: { legend: { display: false } }
            }
        });
    })
    .catch(function () {
        document.getElementById('dashError').hidden = false;
    });