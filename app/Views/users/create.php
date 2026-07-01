<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Create User</h1>
            <p class="text-muted mb-0">Add a new staff or system account.</p>
        </div>
        <a href="<?= e(base_url('/users')) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Users
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e(base_url('/users')) ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="username" class="form-label fw-medium">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?= e($old['username'] ?? '') ?>" required autofocus>
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-medium">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password"
                               required minlength="6" autocomplete="new-password">
                        <div class="form-text">Minimum 6 characters.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="first_name" class="form-label fw-medium">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name"
                               value="<?= e($old['first_name'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="last_name" class="form-label fw-medium">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name"
                               value="<?= e($old['last_name'] ?? '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= e($old['email'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-medium">Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone"
                               value="<?= e($old['phone'] ?? '') ?>">
                    </div>

                    <div class="col-md-4">
                        <label for="role_id" class="form-label fw-medium">Role <span class="text-danger">*</span></label>
                        <select class="form-select" id="role_id" name="role_id" required>
                            <option value="">Select role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= (int) $role['id'] ?>"
                                    <?= (int) ($old['role_id'] ?? 0) === (int) $role['id'] ? 'selected' : '' ?>>
                                    <?= e($role['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="branch_id" class="form-label fw-medium">Branch</label>
                        <select class="form-select" id="branch_id" name="branch_id">
                            <option value="">No branch</option>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?= (int) $branch['id'] ?>"
                                    <?= (int) ($old['branch_id'] ?? 0) === (int) $branch['id'] ? 'selected' : '' ?>>
                                    <?= e($branch['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="status" class="form-label fw-medium">Status</label>
                        <select class="form-select" id="status" name="status">
                            <?php foreach (['active', 'inactive', 'suspended'] as $status): ?>
                                <option value="<?= $status ?>"
                                    <?= ($old['status'] ?? 'active') === $status ? 'selected' : '' ?>>
                                    <?= ucfirst($status) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-person-plus me-1"></i>Create User
                        </button>
                        <a href="<?= e(base_url('/users')) ?>" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
