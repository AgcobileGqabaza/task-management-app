<?php $pageTitle = 'Calendar - TaskFlow'; ?>
<?php require __DIR__ . '/includes/header.php'; ?>
<?php require __DIR__ . '/includes/navbar.php'; ?>
<div class="app-content container-fluid py-5">
    <div class="row">
        <div class="col-lg-3 mb-4 mb-lg-0">
            <?php require __DIR__ . '/includes/sidebar.php'; ?>
        </div>
        <div class="col-lg-9">
            <div class="card rounded-4 shadow-sm border-0 p-5 text-center">
                <span class="badge bg-purple bg-opacity-15 text-purple rounded-pill mb-3">Calendar</span>
                <h1 class="h3 fw-bold mb-3">Your weekly planner</h1>
                <p class="text-muted mb-4">This calendar view is a soft skeleton for future event tracking and schedule planning.</p>
                <div class="calendar-grid row g-3">
                    <?php foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day): ?>
                        <div class="col-6 col-md-3">
                            <div class="p-4 rounded-4 bg-light h-100">
                                <h6 class="mb-2 fw-semibold"><?= $day ?></h6>
                                <p class="text-muted small mb-0">No scheduled tasks. Add a task or category to start planning.</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
