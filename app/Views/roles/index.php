<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Roles</h1>
            <p class="text-muted mb-0">Manage user roles and permissions groups.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                <?= count($roles) ?> total
            </span>
            <a href="<?= e(base_url('/roles/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Add Role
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
            <?php if (empty($roles)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-shield display-6 d-block mb-3"></i>
                    <p class="mb-0">No roles found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Users</th>
                                <th>Created</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roles as $role): ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $role['id'] ?></td>
                                    <td class="fw-semibold"><?= e($role['name']) ?></td>
                                    <td class="text-muted small">
                                        <?= e($role['description'] ?? '—') ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            <?= (int) $role['user_count'] ?> user(s)
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($role['created_at']) ? e(date('M j, Y', strtotime($role['created_at']))) : '—' ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/roles/edit?id=' . (int) $role['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ((int) $role['user_count'] === 0): ?>
                                            <form method="POST" action="<?= e(base_url('/roles/delete')) ?>"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this role?');">
                                                <input type="hidden" name="id" value="<?= (int) $role['id'] ?>">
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
