<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Branches</h1>
            <p class="text-muted mb-0">Manage campus and training center locations.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                <?= count($branches) ?> total
            </span>
            <a href="<?= e(base_url('/branches/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Add Branch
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
            <?php if (empty($branches)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-building display-6 d-block mb-3"></i>
                    <p class="mb-0">No branches found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Branch</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>Usage</th>
                                <th>Created</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($branches as $branch): ?>
                                <?php
                                $inUse = (int) $branch['user_count'] > 0
                                    || (int) $branch['batch_count'] > 0
                                    || (int) $branch['student_count'] > 0;
                                ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $branch['id'] ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e($branch['name']) ?></div>
                                        <div class="small text-muted"><?= e($branch['code']) ?></div>
                                    </td>
                                    <td>
                                        <?php if (!empty($branch['phone'])): ?>
                                            <div class="small"><i class="bi bi-telephone me-1 text-muted"></i><?= e($branch['phone']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($branch['email'])): ?>
                                            <div class="small"><i class="bi bi-envelope me-1 text-muted"></i><?= e($branch['email']) ?></div>
                                        <?php endif; ?>
                                        <?php if (empty($branch['phone']) && empty($branch['email'])): ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small text-muted" style="max-width: 220px;">
                                        <?= e($branch['address'] ?? '—') ?>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <span class="badge bg-secondary-subtle text-secondary me-1"><?= (int) $branch['user_count'] ?> users</span>
                                            <span class="badge bg-info-subtle text-info me-1"><?= (int) $branch['batch_count'] ?> batches</span>
                                            <span class="badge bg-warning-subtle text-warning"><?= (int) $branch['student_count'] ?> students</span>
                                        </div>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($branch['created_at']) ? e(date('M j, Y', strtotime($branch['created_at']))) : '—' ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/branches/edit?id=' . (int) $branch['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if (!$inUse): ?>
                                            <form method="POST" action="<?= e(base_url('/branches/delete')) ?>"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this branch?');">
                                                <input type="hidden" name="id" value="<?= (int) $branch['id'] ?>">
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
