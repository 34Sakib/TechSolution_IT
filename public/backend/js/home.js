
// Toggle Sidebar
document.querySelector('.toggle-sidebar').addEventListener('click', function () {
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    const footer = document.querySelector('.dashboard-footer');

    sidebar.classList.toggle('collapsed');
    if (sidebar.classList.contains('collapsed')) {
        sidebar.style.width = '70px';
        mainContent.style.marginLeft = '70px';
        footer.style.marginLeft = '70px';
    } else {
        sidebar.style.width = 'var(--sidebar-width)';
        mainContent.style.marginLeft = 'var(--sidebar-width)';
        footer.style.marginLeft = 'var(--sidebar-width)';
    }
});

// Revenue Chart - Only initialize if element exists
const revenueChartEl = document.getElementById('revenueChart');
if (revenueChartEl) {
    const revenueCtx = revenueChartEl.getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Revenue',
                data: [12000, 19000, 15000, 25000, 22000, 30000, 28000, 35000, 30000, 40000, 38000, 45000],
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Project Status Chart
const projectChartEl = document.getElementById('projectStatusChart');
if (projectChartEl) {
    const projectCtx = projectChartEl.getContext('2d');
    const projectChart = new Chart(projectCtx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'In Progress', 'On Hold', 'Cancelled'],
            datasets: [{
                data: [45, 30, 15, 10],
                backgroundColor: ['#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'right'
                }
            }
        }
    });
}
