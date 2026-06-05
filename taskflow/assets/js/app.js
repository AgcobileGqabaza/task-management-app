document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.app-sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show-sidebar');
        });
    }

    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            if (!confirm('Are you sure you want to remove this item?')) {
                event.preventDefault();
            }
        });
    });

    const taskChart = document.getElementById('taskChart');
    if (taskChart && window.Chart) {
        const completed = parseInt(taskChart.dataset.completed, 10) || 0;
        const pending = parseInt(taskChart.dataset.pending, 10) || 0;
        const overdue = parseInt(taskChart.dataset.overdue, 10) || 0;

        new Chart(taskChart, {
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
                    legend: {
                        position: 'bottom',
                        labels: { color: '#6B7280', boxWidth: 12, boxHeight: 12 },
                    },
                },
            },
        });
    }

    const taskSearch = document.getElementById('taskSearch');
    const filterCategory = document.getElementById('filterCategory');
    const filterPriority = document.getElementById('filterPriority');
    const filterStatus = document.getElementById('filterStatus');
    const taskElements = document.querySelectorAll('.task-card');

    if (taskSearch && filterCategory && filterPriority && filterStatus && taskElements.length > 0) {
        const filterTasks = () => {
            const search = taskSearch.value.toLowerCase();
            const category = filterCategory.value;
            const priority = filterPriority.value;
            const status = filterStatus.value;

            taskElements.forEach(card => {
                const title = card.dataset.title || '';
                const cardCategory = card.dataset.category || '';
                const cardPriority = card.dataset.priority || '';
                const cardStatus = card.dataset.status || '';

                const matchesSearch = !search || title.includes(search);
                const matchesCategory = !category || cardCategory === category;
                const matchesPriority = !priority || cardPriority === priority;
                const matchesStatus = !status || cardStatus === status;

                card.style.display = matchesSearch && matchesCategory && matchesPriority && matchesStatus ? 'block' : 'none';
            });
        };

        [taskSearch, filterCategory, filterPriority, filterStatus].forEach(input => {
            input.addEventListener('input', filterTasks);
            input.addEventListener('change', filterTasks);
        });
    }
});
