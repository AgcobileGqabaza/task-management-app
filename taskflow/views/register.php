<?php $pageTitle = 'Register - TaskFlow'; ?>
<?php require __DIR__ . '/includes/header.php'; ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6">
            <div class="card rounded-4 shadow-sm border-0 overflow-hidden">
                <div class="card-body p-5">
                    <h2 class="fw-bold mb-3">Create your account</h2>
                    <p class="text-muted mb-4">Register to build a modern task planner with a clean workspace.</p>

                    <?php if (!empty($_SESSION['error'])): ?>
                        <div class="alert alert-danger rounded-4"><?= htmlspecialchars($_SESSION['error']) ?></div>
                        <?php unset($_SESSION['error']); ?>
                    <?php endif; ?>

                    <form action="<?= siteUrl('register') ?>" method="post" class="needs-validation" novalidate>
                        <div class="mb-4 form-floating">
                            <input type="text" class="form-control rounded-4" id="full_name" name="full_name" placeholder="Full Name" value="<?= htmlspecialchars(old('full_name')) ?>" required>
                            <label for="full_name">Full Name</label>
                        </div>
                        <div class="mb-4 form-floating">
                            <input type="email" class="form-control rounded-4" id="email" name="email" placeholder="Email address" value="<?= htmlspecialchars(old('email')) ?>" required>
                            <label for="email">Email address</label>
                        </div>
                        <div class="mb-3 form-floating">
                            <input type="password" class="form-control rounded-4" id="password" name="password" placeholder="Password" required>
                            <label for="password">Password</label>
                        </div>
                        <div class="mb-4 form-floating">
                            <input type="password" class="form-control rounded-4" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                            <label for="confirm_password">Confirm Password</label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100">Register</button>
                    </form>
                </div>
                <div class="card-footer bg-light border-0 text-center py-4">
                    <span class="text-muted">Already have an account?</span>
                    <a href="<?= siteUrl('login') ?>" class="text-purple fw-semibold">Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
