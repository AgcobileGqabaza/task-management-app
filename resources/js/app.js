document.addEventListener('DOMContentLoaded', function () {
    const toggleButton = document.querySelector('[data-sidebar-toggle]');
    const mobileSidebar = document.getElementById('mobileSidebar');
    const mobileClose = document.querySelector('[data-sidebar-close]');

    if (toggleButton && mobileSidebar) {
        toggleButton.addEventListener('click', function () {
            mobileSidebar.classList.toggle('hidden');
        });
    }

    if (mobileClose && mobileSidebar) {
        mobileClose.addEventListener('click', function () {
            mobileSidebar.classList.add('hidden');
        });
    }

    const chartCanvas = document.querySelector('#taskChart');
    if (chartCanvas && window.Chart) {
        const completed = Number(chartCanvas.dataset.completed || 0);
        const pending = Number(chartCanvas.dataset.pending || 0);
        const overdue = Number(chartCanvas.dataset.overdue || 0);

        new Chart(chartCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'Pending', 'Overdue'],
                datasets: [{
                    data: [completed, pending, overdue],
                    backgroundColor: ['#10B981', '#8B5CF6', '#EF4444'],
                    borderWidth: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { color: '#374151', padding: 16 } },
                },
            },
        });
    }
});
