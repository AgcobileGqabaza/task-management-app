<?php
/** @var array{total:int,completed:int,pending:int,overdue:int} $stats */
/** @var Task[] $recentTasks */
/** @var string $currentDate */
$pageTitle = 'Dashboard - TaskFlow';
?>
<?php require __DIR__ . '/includes/header.php'; ?> 
<?php require __DIR__ . '/includes/navbar.php'; ?>
<div class="app-content container-fluid py-5">
    <div class="row">
        <div class="col-lg-3 mb-4 mb-lg-0">
            <?php require __DIR__ . '/includes/sidebar.php'; ?>
        </div>
        <div class="col-lg-9">
            <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <span class="badge bg-purple bg-opacity-15 text-purple rounded-pill mb-2">Good Morning, Agcobile</span>
                    <h1 class="h2 fw-bold mb-2">Welcome back</h1>
                    <p class="text-muted mb-0">Today is <?= $currentDate ?> — your productivity hub is ready.</p>
                </div>
                <div class="text-muted">Total Active Users: <strong>218</strong></div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="card rounded-4 shadow-sm border-0 p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-purple bg-opacity-15 text-purple rounded-pill"><i class="fas fa-tasks"></i></span>
                            <span class="text-muted small">Total Tasks</span>
                        </div>
                        <h2 class="fw-bold mb-1"><?= intval($stats['total']) ?></h2>
                        <p class="text-muted mb-0">All tasks across your current workspace.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card rounded-4 shadow-sm border-0 p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-success bg-opacity-15 text-success rounded-pill"><i class="fas fa-check"></i></span>
                            <span class="text-muted small">Completed</span>
                        </div>
                        <h2 class="fw-bold mb-1"><?= intval($stats['completed']) ?></h2>
                        <p class="text-muted mb-0">Tasks finished with clean focus.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card rounded-4 shadow-sm border-0 p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-warning bg-opacity-15 text-warning rounded-pill"><i class="fas fa-clock"></i></span>
                            <span class="text-muted small">Pending</span>
                        </div>
                        <h2 class="fw-bold mb-1"><?= intval($stats['pending']) ?></h2>
                        <p class="text-muted mb-0">Tasks waiting to be started.</p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card rounded-4 shadow-sm border-0 p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-danger bg-opacity-15 text-danger rounded-pill"><i class="fas fa-exclamation-triangle"></i></span>
                            <span class="text-muted small">Overdue</span>
                        </div>
                        <h2 class="fw-bold mb-1"><?= intval($stats['overdue']) ?></h2>
                        <p class="text-muted mb-0">Tasks that need your attention.</p>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-6">
                    <div class="card rounded-4 shadow-sm border-0 p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <h5 class="fw-bold mb-1">Recent Tasks</h5>
                                <p class="text-muted small mb-0">Your latest entries in one calm view.</p>
                            </div>
                            <a href="<?= siteUrl('tasks') ?>" class="text-purple small fw-semibold">View all</a>
                        </div>
                        <?php foreach ($recentTasks as $task): ?>
                            <div class="recent-task d-flex align-items-start gap-3 mb-4 pb-3 border-bottom">
                                <div class="avatar-sm bg-light rounded-4 d-flex align-items-center justify-content-center text-purple"><i class="fas fa-check-double"></i></div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-semibold"><?= htmlspecialchars($task->title) ?></h6>
                                    <div class="d-flex flex-wrap gap-2 align-items-center text-muted small">
                                        <span class="badge rounded-pill bg-light text-dark"><?= htmlspecialchars($task->category_name) ?></span>
                                        <span class="badge rounded-pill bg-light text-dark"><?= htmlspecialchars($task->priority) ?> Priority</span>
                                        <span class="badge rounded-pill bg-light text-dark">Due <?= htmlspecialchars(date('M j', strtotime($task->due_date))) ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card rounded-4 shadow-sm border-0 p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <h5 class="fw-bold mb-1">Productivity Chart</h5>
                                <p class="text-muted small mb-0">Track completed, pending, and overdue tasks.</p>
                            </div>
                        </div>
                        <canvas id="taskChart" data-completed="<?= intval($stats['completed']) ?>" data-pending="<?= intval($stats['pending']) ?>" data-overdue="<?= intval($stats['overdue']) ?>" height="260"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
