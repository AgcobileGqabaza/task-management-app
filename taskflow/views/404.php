<?php $pageTitle = 'Page Not Found'; ?>
<?php require __DIR__ . '/includes/header.php'; ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 text-center">
            <div class="p-5 bg-white rounded-4 shadow-sm">
                <h1 class="display-4 fw-bold text-purple mb-3">404</h1>
                <p class="lead text-muted mb-4">The page you requested could not be found. Return to the dashboard or explore tasks.</p>
                <a href="<?= siteUrl('dashboard') ?>" class="btn btn-primary rounded-pill px-5">Go to Dashboard</a>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
