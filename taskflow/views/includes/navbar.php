<nav class="navbar navbar-expand-lg navbar-light app-navbar shadow-sm border-bottom bg-white fixed-top">
    <div class="container-fluid">
        <button class="btn btn-outline-primary d-lg-none me-2" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <a class="navbar-brand fw-bold text-purple" href="<?= siteUrl('dashboard') ?>"><i class="fas fa-check-circle me-2"></i>TaskFlow</a>

        <form class="d-none d-md-flex ms-3 flex-grow-1" role="search" action="<?= siteUrl('tasks') ?>" method="get">
            <input type="hidden" name="page" value="tasks">
            <div class="input-group">
                <span class="input-group-text bg-white border-0 text-muted"><i class="fas fa-search"></i></span>
                <input type="search" name="search" class="form-control rounded-pill border-0 shadow-sm" placeholder="Search tasks..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>
        </form>

        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary position-relative d-none d-md-inline-flex">
                <i class="fas fa-bell"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
            </button>
            <div class="dropdown">
                <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar bg-purple text-white rounded-circle d-flex align-items-center justify-content-center me-2">A</div>
                    <span class="d-none d-md-inline-block text-uppercase fw-semibold small">Profile</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userMenu">
                    <li><a class="dropdown-item" href="<?= siteUrl('profile') ?>"><i class="fas fa-user me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="<?= siteUrl('categories') ?>"><i class="fas fa-layer-group me-2"></i>Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= siteUrl('logout') ?>"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
