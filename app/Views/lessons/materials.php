<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Lesson Materials</h1>
            <p class="text-muted mb-0">
                <?= e($lesson['title']) ?> — <?= e($lesson['course_title']) ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= e(base_url('/materials/create?course_id=' . (int) $lesson['course_id'] . '&lesson_id=' . (int) $lesson['id'])) ?>"
               class="btn btn-outline-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Full Add Form
            </a>
            <a href="<?= e(base_url('/lessons?course_id=' . (int) $lesson['course_id'])) ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to Lessons
            </a>
        </div>
    </div>

    <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-3">Quick Add Material</h5>
                    <form method="POST" action="<?= e(base_url('/lessons/materials/add')) ?>" enctype="multipart/form-data">
                        <input type="hidden" name="lesson_id" value="<?= (int) $lesson['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Type</label>
                            <select class="form-select" name="type">
                                <?php foreach (Material::types() as $type): ?>
                                    <option value="<?= e($type) ?>"><?= e(Material::typeLabel($type)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Upload File</label>
                            <input type="file" class="form-control" name="file">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Or URL</label>
                            <input type="url" class="form-control" name="url" placeholder="https://...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Duration (min)</label>
                            <input type="number" class="form-control" name="duration" min="0" placeholder="For videos">
                        </div>
                        <button type="submit" class="btn btn-accent w-100"><i class="bi bi-plus-lg me-1"></i>Add Material</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <?php if (empty($materials)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-folder2-open display-6 d-block mb-3"></i>
                            <p class="mb-0">No materials in this lesson yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 admin-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Material</th>
                                        <th>Type</th>
                                        <th>Source</th>
                                        <th>Duration</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($materials as $i => $m): ?>
                                        <tr>
                                            <td class="text-muted"><?= $i + 1 ?></td>
                                            <td class="fw-semibold"><?= e($m['title']) ?></td>
                                            <td><span class="badge bg-light text-dark"><?= e(Material::typeLabel($m['type'])) ?></span></td>
                                            <td class="small">
                                                <?php if (!empty($m['file_path'])): ?>
                                                    <a href="<?= e(asset_url($m['file_path'])) ?>" target="_blank" rel="noopener">
                                                        <i class="bi bi-file-earmark me-1"></i>File
                                                    </a>
                                                <?php elseif (!empty($m['url'])): ?>
                                                    <a href="<?= e($m['url']) ?>" target="_blank" rel="noopener">
                                                        <i class="bi bi-link-45deg me-1"></i>URL
                                                    </a>
                                                <?php else: ?>
                                                    —
                                                <?php endif; ?>
                                            </td>
                                            <td><?= !empty($m['duration']) ? (int) $m['duration'] . ' min' : '—' ?></td>
                                            <td class="text-end">
                                                <a href="<?= e(base_url('/materials/edit?id=' . (int) $m['id'])) ?>"
                                                   class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                                <form method="POST" action="<?= e(base_url('/materials/delete')) ?>" class="d-inline"
                                                      onsubmit="return confirm('Remove this material?');">
                                                    <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                                    <input type="hidden" name="return_url" value="<?= e('/lessons/materials?id=' . (int) $lesson['id']) ?>">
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
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php';
