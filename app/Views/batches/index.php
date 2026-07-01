<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Batches</h1>
            <p class="text-muted mb-0">Manage course batches, schedules, and trainers.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                <?= (int) ($counts['all'] ?? 0) ?> total
            </span>
            <a href="<?= e(base_url('/batches/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Add Batch
            </a>
        </div>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <ul class="nav nav-pills mb-4 gap-2 flex-wrap">
        <?php
        $tabs = [
            ''          => ['label' => 'All', 'count' => $counts['all'] ?? 0],
            'upcoming'  => ['label' => 'Upcoming', 'count' => $counts['upcoming'] ?? 0],
            'running'   => ['label' => 'Running', 'count' => $counts['running'] ?? 0],
            'completed' => ['label' => 'Completed', 'count' => $counts['completed'] ?? 0],
            'cancelled' => ['label' => 'Cancelled', 'count' => $counts['cancelled'] ?? 0],
        ];
        foreach ($tabs as $key => $tab):
            $url = base_url('/batches' . ($key !== '' ? '?status=' . $key : ''));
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
            <?php if (empty($batches)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-collection display-6 d-block mb-3"></i>
                    <p class="mb-0">No batches found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Batch</th>
                                <th>Course</th>
                                <th>Trainer</th>
                                <th>Branch</th>
                                <th>Schedule</th>
                                <th>Status</th>
                                <th>Enrolled</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($batches as $batch): ?>
                                <?php
                                $statusClass = match ($batch['status']) {
                                    'upcoming'  => 'info',
                                    'running'   => 'success',
                                    'completed' => 'secondary',
                                    'cancelled' => 'danger',
                                    default     => 'secondary',
                                };
                                $scheduleText = Batch::scheduleToText($batch['schedule'] ?? null);
                                ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $batch['id'] ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e($batch['title']) ?></div>
                                        <div class="small text-muted"><?= e($batch['batch_code']) ?></div>
                                    </td>
                                    <td>
                                        <div class="small fw-medium"><?= e($batch['course_title']) ?></div>
                                        <div class="small text-muted"><?= e($batch['course_code']) ?></div>
                                    </td>
                                    <td class="small"><?= e(Batch::trainerDisplayName($batch)) ?></td>
                                    <td class="small"><?= e($batch['branch_name'] ?? '—') ?></td>
                                    <td class="small text-muted">
                                        <?php if (!empty($batch['start_date'])): ?>
                                            <div><?= e(date('M j, Y', strtotime($batch['start_date']))) ?>
                                                <?php if (!empty($batch['end_date'])): ?>
                                                    – <?= e(date('M j, Y', strtotime($batch['end_date']))) ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($scheduleText !== ''): ?>
                                            <div class="text-truncate" style="max-width: 160px;"><?= e($scheduleText) ?></div>
                                        <?php endif; ?>
                                        <?php if (empty($batch['start_date']) && $scheduleText === ''): ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>">
                                            <?= e(ucfirst($batch['status'])) ?>
                                        </span>
                                        <?php if (!empty($batch['capacity'])): ?>
                                            <div class="small text-muted mt-1">Cap: <?= (int) $batch['capacity'] ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary">
                                            <?= (int) $batch['enrollment_count'] ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/batches/edit?id=' . (int) $batch['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ((int) $batch['enrollment_count'] === 0): ?>
                                            <form method="POST" action="<?= e(base_url('/batches/delete')) ?>"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this batch?');">
                                                <input type="hidden" name="id" value="<?= (int) $batch['id'] ?>">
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
