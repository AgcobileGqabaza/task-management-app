<?php
/** @var Task[] $tasks */
/** @var Category[] $categories */
$pageTitle = 'Task List - TaskFlow';
?>
<?php require __DIR__ . '/../includes/header.php'; ?> 
<?php require __DIR__ . '/../includes/navbar.php'; ?>
<div class="app-content container-fluid py-5">
    <div class="row">
        <div class="col-lg-3 mb-4 mb-lg-0">
            <?php require __DIR__ . '/../includes/sidebar.php'; ?>
        </div>
        <div class="col-lg-9">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
                <div>
                    <span class="badge bg-orange bg-opacity-15 text-orange rounded-pill mb-2">Tasks</span>
                    <h1 class="h3 fw-bold mb-1">Daily Planner</h1>
                    <p class="text-muted mb-0">Find your tasks, sort by priority, and keep your schedule focused.</p>
                </div>
                <a href="<?= siteUrl('tasks-create') ?>" class="btn btn-primary rounded-pill px-4">New Task</a>
            </div>

            <div class="card rounded-4 shadow-sm border-0 p-4 mb-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input id="taskSearch" type="search" class="form-control rounded-pill" placeholder="Search tasks..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    </div>
                    <div class="col-md-8 row g-3">
                        <div class="col-sm-4">
                            <select id="filterCategory" class="form-select rounded-pill">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category->id ?>" <?= isset($_GET['category']) && $_GET['category'] == $category->id ? 'selected' : '' ?>><?= htmlspecialchars($category->name) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select id="filterPriority" class="form-select rounded-pill">
                                <option value="">All Priorities</option>
                                <option value="Low" <?= ($_GET['priority'] ?? '') === 'Low' ? 'selected' : '' ?>>Low</option>
                                <option value="Medium" <?= ($_GET['priority'] ?? '') === 'Medium' ? 'selected' : '' ?>>Medium</option>
                                <option value="High" <?= ($_GET['priority'] ?? '') === 'High' ? 'selected' : '' ?>>High</option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <select id="filterStatus" class="form-select rounded-pill">
                                <option value="">All Status</option>
                                <option value="Pending" <?= ($_GET['status'] ?? '') === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="In Progress" <?= ($_GET['status'] ?? '') === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="Completed" <?= ($_GET['status'] ?? '') === 'Completed' ? 'selected' : '' ?>>Completed</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div id="taskList" class="row g-4">
                <?php if (empty($tasks)): ?>
                    <div class="col-12">
                        <div class="card rounded-4 border-0 shadow-sm p-5 text-center">
                            <h4 class="fw-bold">No tasks found</h4>
                            <p class="text-muted mb-4">Create your next task to populate this planner.</p>
                            <a href="<?= siteUrl('tasks-create') ?>" class="btn btn-primary rounded-pill px-4">Add Task</a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php foreach ($tasks as $task): ?>
                    <div class="col-12 task-card" data-title="<?= htmlspecialchars(strtolower($task->title)) ?>" data-category="<?= htmlspecialchars($task->category_id) ?>" data-priority="<?= htmlspecialchars($task->priority) ?>" data-status="<?= htmlspecialchars($task->status) ?>">
                        <div class="card rounded-4 shadow-sm border-0 p-4">
                            <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between gap-3 mb-3">
                                <div>
                                    <h5 class="fw-bold mb-2"><?= htmlspecialchars($task->title) ?></h5>
                                    <p class="text-muted mb-2"><?= htmlspecialchars($task->description) ?></p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="badge bg-light text-dark"><?= htmlspecialchars($task->category_name) ?></span>
                                        <span class="badge rounded-pill <?= $task->priority === 'High' ? 'bg-danger bg-opacity-15 text-danger' : ($task->priority === 'Medium' ? 'bg-warning bg-opacity-15 text-warning' : 'bg-success bg-opacity-15 text-success') ?>"><?= htmlspecialchars($task->priority) ?></span>
                                        <span class="badge rounded-pill <?= $task->status === 'Completed' ? 'bg-success bg-opacity-15 text-success' : ($task->status === 'In Progress' ? 'bg-purple bg-opacity-15 text-purple' : 'bg-secondary bg-opacity-15 text-secondary') ?>"><?= htmlspecialchars($task->status) ?></span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="text-muted small">Due <?= htmlspecialchars(date('M j, Y', strtotime($task->due_date))) ?></div>
                                    <div class="mt-3 d-flex gap-2 justify-content-end flex-wrap">
                                        <a href="<?= siteUrl('tasks-show', ['id' => $task->id]) ?>" class="btn btn-outline-secondary btn-sm rounded-pill">View</a>
                                        <a href="<?= siteUrl('tasks-edit', ['id' => $task->id]) ?>" class="btn btn-outline-primary btn-sm rounded-pill">Edit</a>
                                        <a href="<?= siteUrl('tasks-delete', ['id' => $task->id]) ?>" class="btn btn-outline-danger btn-sm rounded-pill btn-delete">Delete</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
