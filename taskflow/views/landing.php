<?php $pageTitle = 'Organize Your Tasks. Simplify Your Life.'; ?>
<?php require __DIR__ . '/includes/header.php'; ?>
<div class="container py-5">
    <div class="row align-items-center gy-5">
        <div class="col-lg-6">
            <span class="badge bg-purple text-white rounded-pill mb-3">Modern Task Planner</span>
            <h1 class="display-5 fw-bold lh-1 mb-4">Organize Your Tasks. Simplify Your Life.</h1>
            <p class="lead text-muted mb-4">Manage projects, deadlines, priorities, and daily activities in one beautiful workspace.</p>
            <div class="d-flex gap-3 flex-column flex-sm-row">
                <a href="<?= siteUrl('register') ?>" class="btn btn-primary btn-lg rounded-pill px-5">Get Started</a>
                <a href="<?= siteUrl('login') ?>" class="btn btn-outline-secondary btn-lg rounded-pill px-5">Login</a>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="feature-hero p-5 rounded-4 shadow-sm bg-white">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <span class="badge bg-purple bg-opacity-15 text-purple rounded-pill px-3 py-2">TaskFlow Preview</span>
                    <i class="fas fa-ellipsis-h text-muted"></i>
                </div>
                <div class="d-flex gap-3 align-items-center mb-4">
                    <div class="avatar-md bg-purple bg-opacity-10 text-purple rounded-4 d-flex align-items-center justify-content-center"><i class="fas fa-check fa-lg"></i></div>
                    <div>
                        <h5 class="mb-1 fw-bold">Daily Planner</h5>
                        <p class="mb-0 text-muted">A calm workspace for task focus.</p>
                    </div>
                </div>
                <div class="d-grid gap-3">
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <h6 class="mb-2">Task Management</h6>
                        <p class="text-muted small mb-0">Organize every item with clarity and speed.</p>
                    </div>
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <h6 class="mb-2">Categories</h6>
                        <p class="text-muted small mb-0">Group work, personal items, and priorities.</p>
                    </div>
                    <div class="card border-0 rounded-4 shadow-sm p-4">
                        <h6 class="mb-2">Priorities</h6>
                        <p class="text-muted small mb-0">Visual badges help you move faster.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row text-center mt-5 gy-4">
        <div class="col-md-4">
            <div class="stat-card p-4 bg-white rounded-4 shadow-sm">
                <h2 class="display-6 text-purple mb-1">500+</h2>
                <p class="text-muted mb-0">Tasks Managed</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-4 bg-white rounded-4 shadow-sm">
                <h2 class="display-6 text-purple mb-1">200+</h2>
                <p class="text-muted mb-0">Users</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card p-4 bg-white rounded-4 shadow-sm">
                <h2 class="display-6 text-purple mb-1">95%</h2>
                <p class="text-muted mb-0">Productivity Increase</p>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
