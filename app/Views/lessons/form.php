<?php
$isEdit = !empty($lesson);
$formAction = $isEdit ? base_url('/lessons/update') : base_url('/lessons');
$pageHeading = $isEdit ? 'Edit Lesson' : 'Create Lesson';
$backUrl = base_url('/lessons' . (($isEdit ? (int) $lesson['course_id'] : $presetCourseId) > 0
    ? '?course_id=' . ($isEdit ? (int) $lesson['course_id'] : $presetCourseId) : ''));

$courseId = (int) ($old['course_id'] ?? ($lesson['course_id'] ?? $presetCourseId));
$title = $old['title'] ?? ($lesson['title'] ?? '');
$description = $old['description'] ?? ($lesson['description'] ?? '');
$orderIndex = $old['order_index'] ?? ($lesson['order_index'] ?? '');
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0">Define a lesson within a course curriculum.</p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>

    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $lesson['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="course_id" class="form-label fw-medium">Course <span class="text-danger">*</span></label>
                        <select class="form-select" id="course_id" name="course_id" required>
                            <option value="">Select course</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?= (int) $c['id'] ?>" <?= $courseId === (int) $c['id'] ? 'selected' : '' ?>>
                                    <?= e($c['title']) ?> (<?= e($c['code']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="order_index" class="form-label fw-medium">Order</label>
                        <input type="number" class="form-control" id="order_index" name="order_index"
                               value="<?= e((string) $orderIndex) ?>" min="0" placeholder="e.g. 1">
                    </div>
                    <div class="col-12">
                        <label for="title" class="form-label fw-medium">Lesson Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title"
                               value="<?= e($title) ?>" required autofocus>
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label fw-medium">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?= e($description) ?></textarea>
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Lesson' : 'Create Lesson' ?>
                        </button>
                        <a href="<?= e($backUrl) ?>" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php';
