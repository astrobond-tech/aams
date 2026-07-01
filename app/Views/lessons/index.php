<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Lessons</h1>
            <p class="text-muted mb-0">Organize course curriculum into ordered lessons.</p>
        </div>
        <a href="<?= e(base_url('/lessons/create' . ($courseId > 0 ? '?course_id=' . $courseId : ''))) ?>" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add Lesson
        </a>
    </div>

    <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="<?= e(base_url('/lessons')) ?>" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label fw-medium small mb-1">Filter by course</label>
                    <select class="form-select form-select-sm" name="course_id" onchange="this.form.submit()">
                        <option value="">All courses</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= (int) $c['id'] ?>" <?= $courseId === (int) $c['id'] ? 'selected' : '' ?>>
                                <?= e($c['title']) ?> (<?= e($c['code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if ($courseId > 0): ?>
                    <div class="col-auto">
                        <a href="<?= e(base_url('/materials?course_id=' . $courseId)) ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-folder2-open me-1"></i>Course Materials
                        </a>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($lessons)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-book display-6 d-block mb-3"></i>
                    <p class="mb-0">No lessons found<?= $courseId > 0 ? ' for this course' : '' ?>.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Order</th>
                                <th>Lesson</th>
                                <th>Course</th>
                                <th>Materials</th>
                                <th>Created</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lessons as $lesson): ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $lesson['id'] ?></td>
                                    <td><?= e($lesson['order_index'] ?? '—') ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e($lesson['title']) ?></div>
                                        <?php if (!empty($lesson['description'])): ?>
                                            <div class="small text-muted text-truncate" style="max-width:280px;"><?= e($lesson['description']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small">
                                        <div><?= e($lesson['course_title']) ?></div>
                                        <div class="text-muted"><?= e($lesson['course_code']) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary"><?= (int) $lesson['material_count'] ?> items</span>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($lesson['created_at']) ? e(date('M j, Y', strtotime($lesson['created_at']))) : '—' ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/lessons/materials?id=' . (int) $lesson['id'])) ?>"
                                           class="btn btn-sm btn-outline-secondary" title="Manage materials">
                                            <i class="bi bi-folder2"></i>
                                        </a>
                                        <a href="<?= e(base_url('/lessons/edit?id=' . (int) $lesson['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?= e(base_url('/lessons/delete')) ?>"
                                              class="d-inline" onsubmit="return confirm('Delete this lesson and all its materials?');">
                                            <input type="hidden" name="id" value="<?= (int) $lesson['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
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

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php';
