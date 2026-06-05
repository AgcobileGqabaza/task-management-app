<?php $pageTitle = 'Profile - TaskFlow'; ?>
<?php require __DIR__ . '/includes/header.php'; ?>
<?php require __DIR__ . '/includes/navbar.php'; ?>
<div class="app-content container-fluid py-5">
    <div class="row">
        <div class="col-lg-3 mb-4 mb-lg-0">
            <?php require __DIR__ . '/includes/sidebar.php'; ?>
        </div>
        <div class="col-lg-9">
            <div class="card rounded-4 shadow-sm border-0 p-5">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
                    <div>
                        <span class="badge bg-purple bg-opacity-15 text-purple rounded-pill mb-2">Profile</span>
                        <h1 class="h3 fw-bold mb-1">Your account</h1>
                        <p class="text-muted mb-0">Manage your personal details and app preferences.</p>
                    </div>
                    <a href="<?= siteUrl('dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4">Dashboard</a>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light">
                            <h6 class="text-uppercase text-muted small mb-3">Full Name</h6>
                            <p class="fw-semibold mb-0"><?= htmlspecialchars($user->full_name) ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light">
                            <h6 class="text-uppercase text-muted small mb-3">Email</h6>
                            <p class="fw-semibold mb-0"><?= htmlspecialchars($user->email) ?></p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-4 rounded-4 bg-white border shadow-sm">
                            <h6 class="text-uppercase text-muted small mb-3">About</h6>
                            <p class="text-muted mb-0">TaskFlow keeps your planner clean, lightweight, and distraction-free. Update your account when needed and continue building productive habits.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
