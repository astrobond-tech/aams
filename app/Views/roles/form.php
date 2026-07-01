<?php
$isEdit = !empty($role);
$formAction = $isEdit ? base_url('/roles/update') : base_url('/roles');
$pageHeading = $isEdit ? 'Edit Role' : 'Create Role';
$pageSub = $isEdit ? 'Update role name and description.' : 'Add a new user role.';
$backUrl = base_url('/roles');

$name = $old['name'] ?? ($role['name'] ?? '');
$description = $old['description'] ?? ($role['description'] ?? '');
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0"><?= e($pageSub) ?></p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Roles
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $role['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-medium">Role Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= e($name) ?>" required maxlength="50" autofocus
                               placeholder="e.g. Trainer, Manager">
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label fw-medium">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"
                                  placeholder="Optional description for this role"><?= e($description) ?></textarea>
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Role' : 'Create Role' ?>
                        </button>
                        <a href="<?= e($backUrl) ?>" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
