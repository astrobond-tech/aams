<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Admissions</h1>
            <p class="text-muted mb-0">Review and manage student admission applications.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            <?= (int) ($counts['all'] ?? 0) ?> total
        </span>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <ul class="nav nav-pills mb-4 gap-2">
        <?php
        $tabs = [
            ''         => ['label' => 'All', 'count' => $counts['all'] ?? 0],
            'pending'  => ['label' => 'Pending', 'count' => $counts['pending'] ?? 0],
            'accepted' => ['label' => 'Accepted', 'count' => $counts['accepted'] ?? 0],
            'rejected' => ['label' => 'Rejected', 'count' => $counts['rejected'] ?? 0],
        ];
        foreach ($tabs as $key => $tab):
            $url = base_url('/admissions' . ($key !== '' ? '?status=' . $key : ''));
            $active = ($filter ?? '') === $key;
        ?>
            <li class="nav-item">
                <a class="nav-link <?= $active ? 'active' : '' ?>" href="<?= e($url) ?>">
                    <?= e($tab['label']) ?>
                    <span class="badge <?= $active ? 'bg-light text-dark' : 'bg-secondary-subtle text-secondary' ?> ms-1">
                        <?= (int) $tab['count'] ?>
                    </span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($applications)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox display-6 d-block mb-3"></i>
                    <p class="mb-0">No applications found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Applicant</th>
                                <th>Course</th>
                                <th>Branch</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <?php
                                $statusClass = match ($app['status']) {
                                    'pending'  => 'warning',
                                    'accepted' => 'success',
                                    'rejected' => 'danger',
                                    default    => 'secondary',
                                };
                                ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $app['id'] ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e($app['student_name']) ?></div>
                                        <?php if (!empty($app['email'])): ?>
                                            <div class="small text-muted"><i class="bi bi-envelope me-1"></i><?= e($app['email']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($app['phone'])): ?>
                                            <div class="small text-muted"><i class="bi bi-telephone me-1"></i><?= e($app['phone']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($app['course_title'])): ?>
                                            <div class="small fw-medium"><?= e($app['course_title']) ?></div>
                                            <div class="small text-muted"><?= e($app['course_code']) ?></div>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small"><?= e($app['branch_name'] ?? '—') ?></td>
                                    <td>
                                        <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>">
                                            <?= e(ucfirst($app['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($app['submitted_at']) ? e(date('M j, Y g:i A', strtotime($app['submitted_at']))) : '—' ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/admissions/show?id=' . (int) $app['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if ($app['status'] === 'pending'): ?>
                                            <form method="POST" action="<?= e(base_url('/admissions/status')) ?>" class="d-inline">
                                                <input type="hidden" name="id" value="<?= (int) $app['id'] ?>">
                                                <input type="hidden" name="status" value="accepted">
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Accept">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="<?= e(base_url('/admissions/status')) ?>" class="d-inline">
                                                <input type="hidden" name="id" value="<?= (int) $app['id'] ?>">
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Reject">
                                                    <i class="bi bi-x-lg"></i>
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
