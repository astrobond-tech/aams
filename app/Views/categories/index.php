<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Course Categories</h1>
            <p class="text-muted mb-0">Organize courses into categories and sub-categories.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                <?= count($categories) ?> total
            </span>
            <a href="<?= e(base_url('/categories/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Add Category
            </a>
        </div>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($categories)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-tags display-6 d-block mb-3"></i>
                    <p class="mb-0">No categories found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Parent</th>
                                <th>Courses</th>
                                <th>Sub-categories</th>
                                <th>Created</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <?php
                                $canDelete = (int) $category['course_count'] === 0
                                    && (int) $category['child_count'] === 0;
                                ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $category['id'] ?></td>
                                    <td class="fw-semibold"><?= e($category['name']) ?></td>
                                    <td class="text-muted"><?= e($category['parent_name'] ?? '—') ?></td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            <?= (int) $category['course_count'] ?> course(s)
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info">
                                            <?= (int) $category['child_count'] ?> sub
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($category['created_at']) ? e(date('M j, Y', strtotime($category['created_at']))) : '—' ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/categories/edit?id=' . (int) $category['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ($canDelete): ?>
                                            <form method="POST" action="<?= e(base_url('/categories/delete')) ?>"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this category?');">
                                                <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
