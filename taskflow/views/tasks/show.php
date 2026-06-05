<?php
/** @var Task $task */
$pageTitle = 'Task Details - TaskFlow';
?>
<?php require __DIR__ . '/../includes/header.php'; ?> 
<?php require __DIR__ . '/../includes/navbar.php'; ?>
<div class="app-content container-fluid py-5">
    <div class="row">
        <div class="col-lg-3 mb-4 mb-lg-0">
            <?php require __DIR__ . '/../includes/sidebar.php'; ?>
        </div>
        <div class="col-lg-9">
            <div class="card rounded-4 shadow-sm border-0 p-5">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
                    <div>
                        <span class="badge <?= $task->status === 'Completed' ? 'bg-success bg-opacity-15 text-success' : ($task->status === 'In Progress' ? 'bg-purple bg-opacity-15 text-purple' : 'bg-secondary bg-opacity-15 text-secondary') ?> rounded-pill mb-2"><?= htmlspecialchars($task->status) ?></span>
                        <h1 class="h3 fw-bold mb-1"><?= htmlspecialchars($task->title) ?></h1>
                        <p class="text-muted mb-0">Task details, context, and priority controls in one clean card.</p>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= siteUrl('tasks-edit', ['id' => $task->id]) ?>" class="btn btn-outline-primary rounded-pill">Edit Task</a>
                        <a href="<?= siteUrl('tasks-delete', ['id' => $task->id]) ?>" class="btn btn-outline-danger rounded-pill btn-delete">Delete Task</a>
                        <a href="<?= siteUrl('tasks') ?>" class="btn btn-secondary rounded-pill">Back</a>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light">
                            <h6 class="text-uppercase text-muted small mb-3">Category</h6>
                            <p class="fw-semibold mb-0"><?= htmlspecialchars($task->category_name) ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light">
                            <h6 class="text-uppercase text-muted small mb-3">Priority</h6>
                            <p class="fw-semibold mb-0"><?= htmlspecialchars($task->priority) ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light">
                            <h6 class="text-uppercase text-muted small mb-3">Due Date</h6>
                            <p class="fw-semibold mb-0"><?= htmlspecialchars(date('F j, Y', strtotime($task->due_date))) ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light">
                            <h6 class="text-uppercase text-muted small mb-3">Created</h6>
                            <p class="fw-semibold mb-0"><?= htmlspecialchars(date('F j, Y', strtotime($task->created_at))) ?></p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-4 rounded-4 bg-white border shadow-sm">
                    <h6 class="text-uppercase text-muted small mb-3">Task Description</h6>
                    <p class="text-muted mb-0"><?= nl2br(htmlspecialchars($task->description)) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
