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
<body>
    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= e(base_url('/')) ?>">
                <!-- <i class="bi bi-mortarboard-fill me-2"></i><?= e(app_config('name')) ?> -->
                <img src="<?= e(asset_url('assets/img/rflogo.png')) ?>" alt="<?= e(app_config('name')) ?>" class="img-fluid" style="width: 150px; height: 50px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 py-lg-0 py-2">
                    <li class="nav-item"><a class="nav-link" href="#courses">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="#trainers">Trainers</a></li>
                    <li class="nav-item"><a class="nav-link" href="#enroll">Enroll</a></li>
                    <li class="nav-item"><a class="nav-link" href="#branches">Branches</a></li>
                    <li class="nav-item"><a class="nav-link" href="#apply">Apply</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light btn-sm px-3" href="<?= e(base_url('/login')) ?>">Staff Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?= $content ?? '' ?>

    <footer class="site-footer py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                <img src="<?= e(asset_url('assets/img/rlogo.png')) ?>" alt="<?= e(app_config('name')) ?>" class="img-fluid" style="width: 150px; height: 50px;">
                   
                    <p class="text-white-50 mb-0"><?= e(app_config('tagline')) ?>. Empowering learners with quality training and structured academic pathways.</p>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white mb-3">Quick Links</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#courses">Browse Courses</a></li>
                        <li><a href="#trainers">Our Trainers</a></li>
                        <li><a href="#enroll">Enroll in Batch</a></li>
                        <li><a href="#branches">Our Branches</a></li>
                        <li><a href="#apply">Admission Application</a></li>
                        <li><a href="<?= e(base_url('/login')) ?>">Staff Portal</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white mb-3">Contact</h6>
                    <?php if (!empty($branches)): ?>
                        <?php $mainBranch = $branches[0]; ?>
                        <p class="text-white-50 mb-1"><i class="bi bi-geo-alt me-2"></i><?= e($mainBranch['address'] ?? 'Multiple locations') ?></p>
                        <?php if (!empty($mainBranch['phone'])): ?>
                            <p class="text-white-50 mb-1"><i class="bi bi-telephone me-2"></i><?= e($mainBranch['phone']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($mainBranch['email'])): ?>
                            <p class="text-white-50 mb-0"><i class="bi bi-envelope me-2"></i><?= e($mainBranch['email']) ?></p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-white-50 mb-0">Contact details will appear once branches are configured.</p>
                    <?php endif; ?>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <p class="text-center text-white-50 small mb-0">&copy; <?= date('Y') ?> <?= e(app_config('name')) ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(asset_url('assets/js/home.js')) ?>"></script>
</body>
</html>
