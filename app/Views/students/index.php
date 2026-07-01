<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Students</h1>
            <p class="text-muted mb-0">Manage enrolled learners and student records.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                <?= (int) ($counts['all'] ?? 0) ?> total
            </span>
            <a href="<?= e(base_url('/students/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-person-plus me-1"></i>Add Student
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
            'active'    => ['label' => 'Active', 'count' => $counts['active'] ?? 0],
            'completed' => ['label' => 'Completed', 'count' => $counts['completed'] ?? 0],
            'dropped'   => ['label' => 'Dropped', 'count' => $counts['dropped'] ?? 0],
            'inactive'  => ['label' => 'Inactive', 'count' => $counts['inactive'] ?? 0],
        ];
        foreach ($tabs as $key => $tab):
            $url = base_url('/students' . ($key !== '' ? '?status=' . $key : ''));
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
            <?php if (empty($students)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-mortarboard display-6 d-block mb-3"></i>
                    <p class="mb-0">No students found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Contact</th>
                                <th>Branch</th>
                                <th>Status</th>
                                <th>Enrollments</th>
                                <th>Admitted</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <?php
                                $statusClass = match ($student['current_status']) {
                                    'active'    => 'success',
                                    'completed' => 'primary',
                                    'dropped'   => 'danger',
                                    'inactive'  => 'secondary',
                                    default     => 'secondary',
                                };
                                ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $student['id'] ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e(Student::displayName($student)) ?></div>
                                        <div class="small text-muted"><?= e($student['student_code']) ?></div>
                                        <?php if (!empty($student['linked_username'])): ?>
                                            <div class="small text-muted">@<?= e($student['linked_username']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($student['email'])): ?>
                                            <div class="small"><i class="bi bi-envelope me-1 text-muted"></i><?= e($student['email']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($student['phone'])): ?>
                                            <div class="small"><i class="bi bi-telephone me-1 text-muted"></i><?= e($student['phone']) ?></div>
                                        <?php endif; ?>
                                        <?php if (empty($student['email']) && empty($student['phone'])): ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small"><?= e($student['branch_name'] ?? '—') ?></td>
                                    <td>
                                        <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>">
                                            <?= e(ucfirst($student['current_status'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info-subtle text-info">
                                            <?= (int) $student['enrollment_count'] ?>
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($student['admission_date']) ? e(date('M j, Y', strtotime($student['admission_date']))) : '—' ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/students/edit?id=' . (int) $student['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?= e(base_url('/students/delete')) ?>"
                                              class="d-inline"
                                              onsubmit="return confirm('Delete this student?');">
                                            <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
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
