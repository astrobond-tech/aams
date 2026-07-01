<?php ob_start(); ?>

<section class="login-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="login-card card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="login-icon mx-auto mb-3">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            <h2 class="fw-bold mb-1">Staff Login</h2>
                            <p class="text-muted small mb-0">Sign in to access the admin portal.</p>
                        </div>

                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success py-2 small"><?= e($success) ?></div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="<?= e(base_url('/login')) ?>" novalidate>
                            <div class="mb-3">
                                <label for="username" class="form-label fw-medium">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="username"
                                        name="username"
                                        value="<?= e($username ?? '') ?>"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="Enter username"
                                    >
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-medium">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Enter password"
                                    >
                                </div>
                            </div>

                            <button type="submit" class="btn btn-accent w-100 py-2 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                            </button>
                        </form>

                        <p class="text-center text-muted small mt-4 mb-0">
                            <a href="<?= e(base_url('/')) ?>" class="text-decoration-none">
                                <i class="bi bi-arrow-left me-1"></i>Back to home
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
$branches = [];
require __DIR__ . '/../layouts/public.php';
