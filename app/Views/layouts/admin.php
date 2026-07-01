<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= e($pageTitle ?? app_config('name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset_url('assets/css/home.css')) ?>" rel="stylesheet">
</head>
<body class="admin-body">
    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="<?= e(base_url('/dashboard')) ?>">
                <i class="bi bi-mortarboard-fill me-2"></i><?= e(app_config('name')) ?>
            </a>
            <div class="d-flex align-items-center gap-3">
                <?php $authUser = auth_user(); ?>
                <span class="text-white-50 small d-none d-md-inline">
                    <i class="bi bi-person-circle me-1"></i><?= e(auth_display_name()) ?>
                    <?php if (!empty($authUser['role_name'])): ?>
                        <span class="badge bg-light text-dark ms-1"><?= e($authUser['role_name']) ?></span>
                    <?php endif; ?>
                </span>
                <a class="btn btn-outline-light btn-sm" href="<?= e(base_url('/logout')) ?>">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <nav class="nav flex-column">
                <a class="nav-link <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= e(base_url('/dashboard')) ?>">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'users' ? 'active' : '' ?>" href="<?= e(base_url('/users')) ?>">
                    <i class="bi bi-people me-2"></i>Users
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'roles' ? 'active' : '' ?>" href="<?= e(base_url('/roles')) ?>">
                    <i class="bi bi-shield-check me-2"></i>Roles
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'courses' ? 'active' : '' ?>" href="<?= e(base_url('/courses')) ?>">
                    <i class="bi bi-journal-bookmark me-2"></i>Courses
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'categories' ? 'active' : '' ?>" href="<?= e(base_url('/categories')) ?>">
                    <i class="bi bi-tags me-2"></i>Categories
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'branches' ? 'active' : '' ?>" href="<?= e(base_url('/branches')) ?>">
                    <i class="bi bi-building me-2"></i>Branches
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'admissions' ? 'active' : '' ?>" href="<?= e(base_url('/admissions')) ?>">
                    <i class="bi bi-inbox me-2"></i>Admissions
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'trainers' ? 'active' : '' ?>" href="<?= e(base_url('/trainers')) ?>">
                    <i class="bi bi-person-workspace me-2"></i>Trainers
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'batches' ? 'active' : '' ?>" href="<?= e(base_url('/batches')) ?>">
                    <i class="bi bi-collection me-2"></i>Batches
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'students' ? 'active' : '' ?>" href="<?= e(base_url('/students')) ?>">
                    <i class="bi bi-mortarboard me-2"></i>Students
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'enrollments' ? 'active' : '' ?>" href="<?= e(base_url('/enrollments')) ?>">
                    <i class="bi bi-person-check me-2"></i>Enrollments
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'questions' ? 'active' : '' ?>" href="<?= e(base_url('/questions')) ?>">
                    <i class="bi bi-patch-question me-2"></i>Questions
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'exams' ? 'active' : '' ?>" href="<?= e(base_url('/exams')) ?>">
                    <i class="bi bi-ui-checks me-2"></i>Exams
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'lessons' ? 'active' : '' ?>" href="<?= e(base_url('/lessons')) ?>">
                    <i class="bi bi-book me-2"></i>Lessons
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'materials' ? 'active' : '' ?>" href="<?= e(base_url('/materials')) ?>">
                    <i class="bi bi-folder2-open me-2"></i>Materials
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'invoices' ? 'active' : '' ?>" href="<?= e(base_url('/invoices')) ?>">
                    <i class="bi bi-receipt me-2"></i>Invoices
                </a>
                <a class="nav-link <?= ($activeNav ?? '') === 'payments' ? 'active' : '' ?>" href="<?= e(base_url('/payments')) ?>">
                    <i class="bi bi-cash-stack me-2"></i>Payments
                </a>
            </nav>
        </aside>

        <main class="admin-main">
            <?= $content ?? '' ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
