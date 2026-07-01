<?php
$isEdit = !empty($branch);
$formAction = $isEdit ? base_url('/branches/update') : base_url('/branches');
$pageHeading = $isEdit ? 'Edit Branch' : 'Create Branch';
$pageSub = $isEdit ? 'Update branch location and contact details.' : 'Add a new branch location.';
$backUrl = base_url('/branches');

$name = $old['name'] ?? ($branch['name'] ?? '');
$code = $old['code'] ?? ($branch['code'] ?? '');
$address = $old['address'] ?? ($branch['address'] ?? '');
$phone = $old['phone'] ?? ($branch['phone'] ?? '');
$email = $old['email'] ?? ($branch['email'] ?? '');
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0"><?= e($pageSub) ?></p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Branches
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $branch['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-medium">Branch Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= e($name) ?>" required maxlength="150" autofocus
                               placeholder="e.g. Main Campus">
                    </div>
                    <div class="col-md-6">
                        <label for="code" class="form-label fw-medium">Branch Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="code" name="code"
                               value="<?= e($code) ?>" required maxlength="50"
                               placeholder="e.g. MAIN">
                    </div>
                    <div class="col-12">
                        <label for="address" class="form-label fw-medium">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2"
                                  placeholder="Full branch address"><?= e($address) ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-medium">Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone"
                               value="<?= e($phone) ?>" placeholder="01XXXXXXXXX">
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= e($email) ?>" placeholder="branch@example.com">
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Branch' : 'Create Branch' ?>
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
