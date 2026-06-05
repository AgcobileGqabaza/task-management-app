<?php $pageTitle = 'Login - TaskFlow'; ?>
<?php require __DIR__ . '/includes/header.php'; ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6">
            <div class="card rounded-4 shadow-sm border-0 overflow-hidden">
                <div class="card-body p-5">
                    <h2 class="fw-bold mb-3">Welcome back</h2>
                    <p class="text-muted mb-4">Sign in to access your personalized task dashboard.</p>

                    <?php if (!empty($_SESSION['error'])): ?>
                        <div class="alert alert-danger rounded-4"><?= htmlspecialchars($_SESSION['error']) ?></div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <form action="<?= siteUrl('login') ?>" method="post" class="needs-validation" novalidate>
                        <div class="mb-4 form-floating">
                            <input type="email" class="form-control rounded-4" id="email" name="email" placeholder="Email address" value="<?= htmlspecialchars(old('email')) ?>" required>
                            <label for="email">Email address</label>
                        </div>
                        <div class="mb-3 form-floating">
                            <input type="password" class="form-control rounded-4" id="password" name="password" placeholder="Password" required>
                            <label for="password">Password</label>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            <a href="#" class="text-purple small">Forgot password?</a>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100">Login</button>
                    </form>
                </div>
                <div class="card-footer bg-light border-0 text-center py-4">
                    <span class="text-muted">New to TaskFlow?</span>
                    <a href="<?= siteUrl('register') ?>" class="text-purple fw-semibold">Create an account</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
