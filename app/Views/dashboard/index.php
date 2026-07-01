<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Welcome back, <?= e(auth_display_name()) ?>.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="dashboard-stat-card">
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div>
                    <p class="stat-label mb-1">Signed in as</p>
                    <h5 class="fw-semibold mb-0"><?= e($user['username'] ?? '') ?></h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-stat-card">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <p class="stat-label mb-1">Role</p>
                    <h5 class="fw-semibold mb-0"><?= e($user['role_name'] ?? 'Staff') ?></h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-stat-card">
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-envelope"></i>
                </div>
                <div>
                    <p class="stat-label mb-1">Email</p>
                    <h5 class="fw-semibold mb-0 text-truncate"><?= e($user['email'] ?? '—') ?></h5>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mt-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-2">Admin Portal</h5>
            <p class="text-muted mb-3">
                You are logged in successfully. Manage users and other modules from the sidebar.
            </p>
            <a href="<?= e(base_url('/users')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-people me-1"></i>View Users
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
