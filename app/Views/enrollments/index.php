<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Enrollments</h1>
            <p class="text-muted mb-0">Manage student batch enrollments and grades.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                <?= (int) ($counts['all'] ?? 0) ?> total
            </span>
            <a href="<?= e(base_url('/enrollments/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Add Enrollment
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
            'enrolled'  => ['label' => 'Enrolled', 'count' => $counts['enrolled'] ?? 0],
            'completed' => ['label' => 'Completed', 'count' => $counts['completed'] ?? 0],
            'dropped'   => ['label' => 'Dropped', 'count' => $counts['dropped'] ?? 0],
        ];
        foreach ($tabs as $key => $tab):
            $url = base_url('/enrollments' . ($key !== '' ? '?status=' . $key : ''));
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
            <?php if (empty($enrollments)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-person-check display-6 d-block mb-3"></i>
                    <p class="mb-0">No enrollments found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Batch / Course</th>
                                <th>Status</th>
                                <th>Grade</th>
                                <th>Enrolled</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrollments as $row): ?>
                                <?php
                                $statusClass = match ($row['status']) {
                                    'enrolled'  => 'success',
                                    'completed' => 'primary',
                                    'dropped'   => 'danger',
                                    default     => 'secondary',
                                };
                                ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $row['id'] ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e(Enrollment::studentDisplayName($row)) ?></div>
                                        <div class="small text-muted"><?= e($row['student_code']) ?></div>
                                    </td>
                                    <td>
                                        <div class="small fw-medium"><?= e($row['batch_title']) ?></div>
                                        <div class="small text-muted"><?= e($row['batch_code']) ?> · <?= e($row['course_title']) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>">
                                            <?= e(ucfirst($row['status'])) ?>
                                        </span>
                                    </td>
                                    <td class="small">
                                        <?= $row['final_grade'] !== null ? e($row['final_grade']) : '—' ?>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($row['enrolled_at']) ? e(date('M j, Y', strtotime($row['enrolled_at']))) : '—' ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/enrollments/edit?id=' . (int) $row['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?= e(base_url('/enrollments/delete')) ?>"
                                              class="d-inline"
                                              onsubmit="return confirm('Delete this enrollment?');">
                                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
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
