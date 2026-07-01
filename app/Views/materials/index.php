<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Materials</h1>
            <p class="text-muted mb-0">Course and lesson resources — videos, PDFs, documents, and links.</p>
        </div>
        <a href="<?= e(base_url('/materials/create' . ($courseId > 0 ? '?course_id=' . $courseId : '') . ($lessonId > 0 ? ($courseId > 0 ? '&' : '?') . 'lesson_id=' . $lessonId : ''))) ?>"
           class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add Material
        </a>
    </div>

    <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="<?= e(base_url('/materials')) ?>" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-medium small mb-1">Course</label>
                    <select class="form-select form-select-sm" name="course_id">
                        <option value="">All courses</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= (int) $c['id'] ?>" <?= $courseId === (int) $c['id'] ? 'selected' : '' ?>>
                                <?= e($c['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                    <?php if ($courseId > 0 || $lessonId > 0): ?>
                        <a href="<?= e(base_url('/materials')) ?>" class="btn btn-light btn-sm">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($materials)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-folder2-open display-6 d-block mb-3"></i>
                    <p class="mb-0">No materials found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Material</th>
                                <th>Course</th>
                                <th>Lesson</th>
                                <th>Type</th>
                                <th>Source</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($materials as $m): ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $m['id'] ?></td>
                                    <td class="fw-semibold"><?= e($m['title']) ?></td>
                                    <td class="small"><?= e($m['course_title']) ?></td>
                                    <td class="small"><?= e($m['lesson_title'] ?? 'Course-level') ?></td>
                                    <td><span class="badge bg-light text-dark"><?= e(Material::typeLabel($m['type'])) ?></span></td>
                                    <td class="small">
                                        <?php if (!empty($m['file_path'])): ?>
                                            <a href="<?= e(asset_url($m['file_path'])) ?>" target="_blank" rel="noopener">File</a>
                                        <?php elseif (!empty($m['url'])): ?>
                                            <a href="<?= e($m['url']) ?>" target="_blank" rel="noopener">Link</a>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/materials/edit?id=' . (int) $m['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="<?= e(base_url('/materials/delete')) ?>" class="d-inline"
                                              onsubmit="return confirm('Delete this material?');">
                                            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                            <input type="hidden" name="return_url" value="<?= e('/materials' . ($courseId > 0 ? '?course_id=' . $courseId : '')) ?>">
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
