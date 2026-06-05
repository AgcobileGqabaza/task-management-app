<?php
/** @var string $mode */
/** @var Task|null $task */
/** @var Category[] $categories */
$pageTitle = ucfirst($mode) . ' Task - TaskFlow';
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
                <div class="mb-4">
                    <span class="badge bg-orange bg-opacity-15 text-orange rounded-pill mb-2"><?= $mode === 'edit' ? 'Edit Task' : 'Create Task' ?></span>
                    <h1 class="h3 fw-bold mb-2"><?= $mode === 'edit' ? 'Update your task details' : 'Add a new task to your planner' ?></h1>
                    <p class="text-muted mb-0">Fill the form below to keep your workflow organized.</p>
                </div>
                <form action="<?= siteUrl($mode === 'edit' ? 'tasks-edit' : 'tasks-create', $mode === 'edit' ? ['id' => $task?->id] : []) ?>" method="post" class="row g-4">
                    <div class="col-12">
                        <div class="form-floating">
                            <input type="text" class="form-control rounded-4" id="title" name="title" placeholder="Task title" value="<?= htmlspecialchars($task?->title ?? old('title')) ?>" required>
                            <label for="title">Task Title</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control rounded-4" id="description" name="description" placeholder="Task description" style="height: 140px" required><?= htmlspecialchars($task?->description ?? old('description')) ?></textarea>
                            <label for="description">Task Description</label>
                        </div>
                    </div>
                    <div class="col-md-6 form-floating">
                        <select class="form-select rounded-4" id="category_id" name="category_id" required>
                            <option value="">Choose category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category->id ?>" <?= (int)($task?->category_id ?? old('category_id')) === $category->id ? 'selected' : '' ?>><?= htmlspecialchars($category->name) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="category_id">Category</label>
                    </div>
                    <div class="col-md-6 form-floating">
                        <select class="form-select rounded-4" id="priority" name="priority" required>
                            <?php foreach (['Low', 'Medium', 'High'] as $priority): ?>
                                <option value="<?= $priority ?>" <?= ($task?->priority ?? old('priority')) === $priority ? 'selected' : '' ?>><?= $priority ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="priority">Priority</label>
                    </div>
                    <div class="col-md-6 form-floating">
                        <select class="form-select rounded-4" id="status" name="status" required>
                            <?php foreach (['Pending', 'In Progress', 'Completed'] as $status): ?>
                                <option value="<?= $status ?>" <?= ($task?->status ?? old('status')) === $status ? 'selected' : '' ?>><?= $status ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="status">Status</label>
                    </div>
                    <div class="col-md-6 form-floating">
                        <input type="date" class="form-control rounded-4" id="due_date" name="due_date" placeholder="Due date" value="<?= htmlspecialchars($task?->due_date ?? old('due_date') ?? date('Y-m-d')) ?>" required>
                        <label for="due_date">Due Date</label>
                    </div>

                    <div class="col-12 d-flex flex-column flex-md-row gap-3 justify-content-end">
                        <a href="<?= siteUrl('tasks') ?>" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4"><?= $mode === 'edit' ? 'Update Task' : 'Save Task' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
