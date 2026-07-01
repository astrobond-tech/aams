<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Users</h1>
            <p class="text-muted mb-0">Manage staff and system user accounts.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                <?= count($users) ?> total
            </span>
            <a href="<?= e(base_url('/users/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-person-plus me-1"></i>Add User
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
            <?php if (empty($users)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-people display-6 d-block mb-3"></i>
                    <p class="mb-0">No users found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th>Branch</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <?php
                                $fullName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
                                $statusClass = match ($user['status']) {
                                    'active'    => 'success',
                                    'inactive'  => 'secondary',
                                    'suspended' => 'danger',
                                    default     => 'secondary',
                                };
                                ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $user['id'] ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e($user['username']) ?></div>
                                        <?php if ($fullName !== ''): ?>
                                            <div class="small text-muted"><?= e($fullName) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($user['email'])): ?>
                                            <div class="small"><i class="bi bi-envelope me-1 text-muted"></i><?= e($user['email']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($user['phone'])): ?>
                                            <div class="small"><i class="bi bi-telephone me-1 text-muted"></i><?= e($user['phone']) ?></div>
                                        <?php endif; ?>
                                        <?php if (empty($user['email']) && empty($user['phone'])): ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($user['role_name'] ?? '—') ?></td>
                                    <td><?= e($user['branch_name'] ?? '—') ?></td>
                                    <td>
                                        <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>">
                                            <?= e(ucfirst($user['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($user['last_login_at']) ? e(date('M j, Y g:i A', strtotime($user['last_login_at']))) : 'Never' ?>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($user['created_at']) ? e(date('M j, Y', strtotime($user['created_at']))) : '—' ?>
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
