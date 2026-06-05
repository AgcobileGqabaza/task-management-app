<aside class="app-sidebar bg-white shadow-sm border rounded-4 p-4 position-sticky top-0">
    <div class="mb-4 text-center">
        <div class="avatar-lg bg-purple text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">T</div>
        <h5 class="mb-1 fw-bold">TaskFlow</h5>
        <p class="text-muted small">Planner & productivity workspace</p>
    </div>
    <ul class="nav nav-pills flex-column gap-2">
        <?php
        $items = [
            ['page' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'fa-tachometer-alt'],
            ['page' => 'tasks', 'label' => 'Tasks', 'icon' => 'fa-clipboard-list'],
            ['page' => 'categories', 'label' => 'Categories', 'icon' => 'fa-tags'],
            ['page' => 'calendar', 'label' => 'Calendar', 'icon' => 'fa-calendar-alt'],
            ['page' => 'profile', 'label' => 'Profile', 'icon' => 'fa-user'],
            ['page' => 'settings', 'label' => 'Settings', 'icon' => 'fa-cog'],
        ];
        $currentPage = $_GET['page'] ?? 'dashboard';
        foreach ($items as $item):
            $active = $currentPage === $item['page'];
        ?>
            <li class="nav-item">
                <a class="nav-link rounded-4 <?= $active ? 'active bg-purple text-white' : 'text-dark bg-light' ?>" href="<?= siteUrl($item['page']) ?>">
                    <i class="fas <?= $item['icon'] ?> me-3"></i> <?= htmlspecialchars($item['label']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <div class="mt-4 p-3 rounded-4 bg-light">
        <p class="small text-muted mb-2">Quick stats</p>
        <div class="d-flex justify-content-between align-items-center">
            <span class="badge bg-purple rounded-pill">Design</span>
            <span class="fw-semibold">12</span>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="badge bg-success rounded-pill">High</span>
            <span class="fw-semibold">4</span>
        </div>
    </div>
</aside>
