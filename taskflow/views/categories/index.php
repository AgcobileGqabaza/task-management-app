<?php
/** @var Category[] $categories */
/** @var Category|null $editCategory */
$pageTitle = 'Categories - TaskFlow';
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
                    <span class="badge bg-purple bg-opacity-15 text-purple rounded-pill mb-2">Categories</span>
                    <h1 class="h3 fw-bold mb-1">Manage your categories</h1>
                    <p class="text-muted mb-0">Add, update, and delete category cards for your task workflow.</p>
                </div>
                <a href="<?= siteUrl('tasks-create') ?>" class="btn btn-primary rounded-pill px-4">Add Task</a>
            </div>

            <div class="row g-4 mb-4">
                <?php foreach ($categories as $category): ?>
                    <div class="col-sm-6 col-xl-4">
                        <div class="card rounded-4 shadow-sm border-0 p-4 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="mb-0 fw-semibold"><?= htmlspecialchars($category->name) ?></h5>
                                <div class="dropdown">
                                    <a class="text-muted" href="#" data-bs-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></a>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <li><a class="dropdown-item" href="<?= siteUrl('categories', ['edit' => $category->id]) ?>">Edit</a></li>
                                        <li><a class="dropdown-item text-danger" href="<?= siteUrl('categories-delete', ['id' => $category->id]) ?>">Delete</a></li>
                                    </ul>
                                </div>
                            </div>
                            <p class="text-muted">Use this category to organize related tasks and keep your list focused.</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="card rounded-4 shadow-sm border-0 p-4">
                <h5 class="fw-bold mb-3"><?= $editCategory ? 'Edit Category' : 'Create Category' ?></h5>
                <form action="<?= $editCategory ? siteUrl('categories-edit', ['id' => $editCategory->id]) : siteUrl('categories') ?>" method="post" class="row g-3">
                    <div class="col-md-9 form-floating">
                        <input type="text" class="form-control rounded-4" id="name" name="name" placeholder="Category name" value="<?= htmlspecialchars($editCategory->name ?? '') ?>" required>
                        <label for="name">Category Name</label>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-primary rounded-pill"><?= $editCategory ? 'Update' : 'Create' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
