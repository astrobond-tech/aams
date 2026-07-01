<?php
$isEdit = !empty($category);
$formAction = $isEdit ? base_url('/categories/update') : base_url('/categories');
$pageHeading = $isEdit ? 'Edit Category' : 'Create Category';
$pageSub = $isEdit ? 'Update category name and parent.' : 'Add a new course category.';
$backUrl = base_url('/categories');

$name = $old['name'] ?? ($category['name'] ?? '');
$parentId = (int) ($old['parent_id'] ?? ($category['parent_id'] ?? 0));
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0"><?= e($pageSub) ?></p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Categories
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-medium">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= e($name) ?>" required maxlength="150" autofocus
                               placeholder="e.g. IT & Software">
                    </div>
                    <div class="col-md-6">
                        <label for="parent_id" class="form-label fw-medium">Parent Category</label>
                        <select class="form-select" id="parent_id" name="parent_id">
                            <option value="">None (top level)</option>
                            <?php foreach ($parents as $parent): ?>
                                <option value="<?= (int) $parent['id'] ?>"
                                    <?= $parentId === (int) $parent['id'] ? 'selected' : '' ?>>
                                    <?= e($parent['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Category' : 'Create Category' ?>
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
