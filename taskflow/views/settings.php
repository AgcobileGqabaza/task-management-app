<?php $pageTitle = 'Settings - TaskFlow'; ?>
<?php require __DIR__ . '/includes/header.php'; ?>
<?php require __DIR__ . '/includes/navbar.php'; ?>
<div class="app-content container-fluid py-5">
    <div class="row">
        <div class="col-lg-3 mb-4 mb-lg-0">
            <?php require __DIR__ . '/includes/sidebar.php'; ?>
        </div>
        <div class="col-lg-9">
            <div class="card rounded-4 shadow-sm border-0 p-5">
                <div class="mb-4">
                    <span class="badge bg-purple bg-opacity-15 text-purple rounded-pill mb-2">Settings</span>
                    <h1 class="h3 fw-bold mb-2">Workspace preferences</h1>
                    <p class="text-muted mb-0">A clean dashboard to configure app behavior and quick access settings.</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light h-100">
                            <h5 class="fw-semibold">Theme</h5>
                            <p class="text-muted mb-3">Purple accent, soft minimal palette, and modern cards.</p>
                            <button class="btn btn-purple rounded-pill px-4">Change theme</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light h-100">
                            <h5 class="fw-semibold">Notifications</h5>
                            <p class="text-muted mb-3">Enable task reminders and alert badges for new items.</p>
                            <button class="btn btn-outline-secondary rounded-pill px-4">Manage notifications</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
