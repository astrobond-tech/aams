<?php
$isEdit = !empty($exam);
$formAction = $isEdit ? base_url('/exams/update') : base_url('/exams');
$old = $old ?? [];

$title = $old['title'] ?? ($exam['title'] ?? '');
$courseId = (int) ($old['course_id'] ?? ($exam['course_id'] ?? 0));
$batchId = (int) ($old['batch_id'] ?? ($exam['batch_id'] ?? 0));
$examType = $old['exam_type'] ?? ($exam['exam_type'] ?? 'scheduled');
$startTime = $old['start_time'] ?? ($exam['start_time'] ?? '');
$endTime = $old['end_time'] ?? ($exam['end_time'] ?? '');
$duration = $old['duration_minutes'] ?? ($exam['duration_minutes'] ?? '');
$totalMarks = $old['total_marks'] ?? ($exam['total_marks'] ?? '');
$passingMark = $old['passing_mark'] ?? ($exam['passing_mark'] ?? '');
$instructions = $old['instructions'] ?? Exam::settingsToText($exam['settings'] ?? null);

if ($startTime !== '') $startTime = date('Y-m-d\TH:i', strtotime($startTime));
if ($endTime !== '') $endTime = date('Y-m-d\TH:i', strtotime($endTime));
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= $isEdit ? 'Edit Exam' : 'Create Exam' ?></h1>
            <p class="text-muted mb-0">Configure exam schedule, marks, and linked course/batch.</p>
        </div>
        <a href="<?= e(base_url('/exams')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>

    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>">
                <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $exam['id'] ?>"><?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-medium">Exam Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" value="<?= e($title) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Exam Type</label>
                        <select class="form-select" name="exam_type">
                            <?php foreach (['scheduled','model_test','practical','live'] as $t): ?>
                                <option value="<?= $t ?>" <?= $examType === $t ? 'selected' : '' ?>><?= e(Exam::typeLabel($t)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Course</label>
                        <select class="form-select" name="course_id">
                            <option value="">None</option>
                            <?php foreach ($courses as $c): ?>
                                <option value="<?= (int) $c['id'] ?>" <?= $courseId === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Batch</label>
                        <select class="form-select" name="batch_id">
                            <option value="">None</option>
                            <?php foreach ($batches as $b): ?>
                                <option value="<?= (int) $b['id'] ?>" <?= $batchId === (int) $b['id'] ? 'selected' : '' ?>><?= e($b['title']) ?> (<?= e($b['batch_code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Start Time</label>
                        <input type="datetime-local" class="form-control" name="start_time" value="<?= e($startTime) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">End Time</label>
                        <input type="datetime-local" class="form-control" name="end_time" value="<?= e($endTime) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Duration (minutes)</label>
                        <input type="number" class="form-control" name="duration_minutes" value="<?= e((string) $duration) ?>" min="1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Total Marks</label>
                        <input type="number" class="form-control" name="total_marks" value="<?= e((string) $totalMarks) ?>" min="0" step="0.01">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Passing Mark</label>
                        <input type="number" class="form-control" name="passing_mark" value="<?= e((string) $passingMark) ?>" min="0" step="0.01">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-medium">Instructions</label>
                        <textarea class="form-control" name="instructions" rows="3" placeholder="Exam rules and instructions for students"><?= e($instructions) ?></textarea>
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update' : 'Create' ?> Exam</button>
                        <?php if ($isEdit): ?>
                            <a href="<?= e(base_url('/exams/questions?id=' . (int) $exam['id'])) ?>" class="btn btn-outline-success ms-2"><i class="bi bi-list-check me-1"></i>Manage Questions</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php';
