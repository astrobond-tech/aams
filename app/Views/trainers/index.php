<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Trainers</h1>
            <p class="text-muted mb-0">Manage trainer profiles and user account links.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                <?= count($trainers) ?> total
            </span>
            <a href="<?= e(base_url('/trainers/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Add Trainer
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
            <?php if (empty($trainers)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-person-workspace display-6 d-block mb-3"></i>
                    <p class="mb-0">No trainers found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Trainer</th>
                                <th>Contact</th>
                                <th>Specialties</th>
                                <th>Hired</th>
                                <th>Batches</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($trainers as $trainer): ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $trainer['id'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php $photoUrl = Trainer::photoUrl($trainer); ?>
                                            <?php if ($photoUrl !== ''): ?>
                                                <img src="<?= e($photoUrl) ?>" alt=""
                                                     class="rounded-circle border flex-shrink-0"
                                                     style="width:40px;height:40px;object-fit:cover;">
                                            <?php else: ?>
                                                <span class="trainer-avatar trainer-avatar--sm flex-shrink-0" aria-hidden="true"><?= e(Trainer::initials($trainer)) ?></span>
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-semibold"><?= e(Trainer::displayName($trainer)) ?></div>
                                                <?php if (!empty($trainer['username'])): ?>
                                                    <div class="small text-muted">@<?= e($trainer['username']) ?></div>
                                                <?php else: ?>
                                                    <div class="small text-muted">No linked user</div>
                                                <?php endif; ?>
                                                <?php if (!empty($trainer['bio'])): ?>
                                                    <div class="small text-muted text-truncate" style="max-width: 260px;">
                                                        <?= e($trainer['bio']) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if (!empty($trainer['email'])): ?>
                                            <div class="small"><i class="bi bi-envelope me-1 text-muted"></i><?= e($trainer['email']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($trainer['phone'])): ?>
                                            <div class="small"><i class="bi bi-telephone me-1 text-muted"></i><?= e($trainer['phone']) ?></div>
                                        <?php endif; ?>
                                        <?php if (empty($trainer['email']) && empty($trainer['phone'])): ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small text-muted" style="max-width: 200px;">
                                        <?= e($trainer['specialties'] ?? '—') ?>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($trainer['hired_at']) ? e(date('M j, Y', strtotime($trainer['hired_at']))) : '—' ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info">
                                            <?= (int) $trainer['batch_count'] ?> batch(es)
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/trainers/edit?id=' . (int) $trainer['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ((int) $trainer['batch_count'] === 0): ?>
                                            <form method="POST" action="<?= e(base_url('/trainers/delete')) ?>"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this trainer?');">
                                                <input type="hidden" name="id" value="<?= (int) $trainer['id'] ?>">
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
