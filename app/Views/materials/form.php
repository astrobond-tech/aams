<?php
$isEdit = !empty($material);
$formAction = $isEdit ? base_url('/materials/update') : base_url('/materials');
$pageHeading = $isEdit ? 'Edit Material' : 'Add Material';
$backUrl = base_url('/materials');

$courseId = (int) ($old['course_id'] ?? ($material['course_id'] ?? $presetCourseId));
$lessonId = (int) ($old['lesson_id'] ?? ($material['lesson_id'] ?? $presetLessonId));
$title = $old['title'] ?? ($material['title'] ?? '');
$type = $old['type'] ?? ($material['type'] ?? 'document');
$filePath = $old['file_path'] ?? ($material['file_path'] ?? '');
$url = $old['url'] ?? ($material['url'] ?? '');
$duration = $old['duration'] ?? ($material['duration'] ?? '');

$createBase = base_url('/materials/create');
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0">Attach files or links to a course or specific lesson.</p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>

    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>" enctype="multipart/form-data">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $material['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="course_id" class="form-label fw-medium">Course <span class="text-danger">*</span></label>
                        <?php if ($isEdit): ?>
                            <input type="hidden" name="course_id" value="<?= (int) $courseId ?>">
                            <input type="text" class="form-control" value="<?= e($material['course_title'] ?? '') ?>" disabled>
                        <?php else: ?>
                        <select class="form-select" id="course_id" name="course_id" required
                                onchange="window.location.href='<?= e($createBase) ?>?course_id=' + this.value">
                            <option value="">Select course</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?= (int) $c['id'] ?>" <?= $courseId === (int) $c['id'] ? 'selected' : '' ?>>
                                    <?= e($c['title']) ?> (<?= e($c['code']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($courseId <= 0): ?>
                            <div class="form-text">Select a course to load available lessons.</div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label for="lesson_id" class="form-label fw-medium">Lesson <span class="text-muted">(optional)</span></label>
                        <select class="form-select" id="lesson_id" name="lesson_id" <?= $courseId <= 0 ? 'disabled' : '' ?>>
                            <option value="">Course-level (no lesson)</option>
                            <?php foreach ($lessons as $l): ?>
                                <option value="<?= (int) $l['id'] ?>" <?= $lessonId === (int) $l['id'] ? 'selected' : '' ?>>
                                    <?= e($l['title']) ?><?= $l['order_index'] !== null ? ' (#' . (int) $l['order_index'] . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label for="title" class="form-label fw-medium">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title"
                               value="<?= e($title) ?>" required autofocus>
                    </div>
                    <div class="col-md-4">
                        <label for="type" class="form-label fw-medium">Type</label>
                        <select class="form-select" id="type" name="type">
                            <?php foreach (Material::types() as $t): ?>
                                <option value="<?= e($t) ?>" <?= $type === $t ? 'selected' : '' ?>>
                                    <?= e(Material::typeLabel($t)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="file" class="form-label fw-medium">Upload File</label>
                        <input type="file" class="form-control" id="file" name="file">
                        <?php if ($isEdit && !empty($material['file_path'])): ?>
                            <div class="form-text">
                                Current: <a href="<?= e(asset_url($material['file_path'])) ?>" target="_blank" rel="noopener">View file</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label for="file_path" class="form-label fw-medium">Or File Path</label>
                        <input type="text" class="form-control" id="file_path" name="file_path"
                               value="<?= e($filePath) ?>" placeholder="uploads/materials/example.pdf">
                    </div>

                    <div class="col-md-8">
                        <label for="url" class="form-label fw-medium">Or External URL</label>
                        <input type="url" class="form-control" id="url" name="url"
                               value="<?= e($url) ?>" placeholder="https://youtube.com/...">
                    </div>
                    <div class="col-md-4">
                        <label for="duration" class="form-label fw-medium">Duration (minutes)</label>
                        <input type="number" class="form-control" id="duration" name="duration"
                               value="<?= e((string) $duration) ?>" min="0" placeholder="For videos">
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Material' : 'Add Material' ?>
                        </button>
                        <a href="<?= e($backUrl) ?>" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php';
