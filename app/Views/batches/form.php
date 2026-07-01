<?php
$isEdit = !empty($batch);
$formAction = $isEdit ? base_url('/batches/update') : base_url('/batches');
$pageHeading = $isEdit ? 'Edit Batch' : 'Create Batch';
$pageSub = $isEdit ? 'Update batch details, schedule, and assignments.' : 'Schedule a new course batch.';
$backUrl = base_url('/batches');

$courseId = (int) ($old['course_id'] ?? ($batch['course_id'] ?? 0));
$title = $old['title'] ?? ($batch['title'] ?? '');
$batchCode = $old['batch_code'] ?? ($batch['batch_code'] ?? '');
$trainerId = (int) ($old['trainer_id'] ?? ($batch['trainer_id'] ?? 0));
$branchId = (int) ($old['branch_id'] ?? ($batch['branch_id'] ?? 0));
$startDate = $old['start_date'] ?? ($batch['start_date'] ?? '');
$endDate = $old['end_date'] ?? ($batch['end_date'] ?? '');
$capacity = $old['capacity'] ?? ($batch['capacity'] ?? '');
$status = $old['status'] ?? ($batch['status'] ?? 'upcoming');
$schedule = $old['schedule'] ?? Batch::scheduleToText($batch['schedule'] ?? null);
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0"><?= e($pageSub) ?></p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Batches
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $batch['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="title" class="form-label fw-medium">Batch Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title"
                               value="<?= e($title) ?>" required autofocus
                               placeholder="e.g. Web Dev Batch — June 2026">
                    </div>
                    <div class="col-md-4">
                        <label for="batch_code" class="form-label fw-medium">Batch Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="batch_code" name="batch_code"
                               value="<?= e($batchCode) ?>" required maxlength="100"
                               placeholder="e.g. WEB-JUN26">
                    </div>

                    <div class="col-md-6">
                        <label for="course_id" class="form-label fw-medium">Course <span class="text-danger">*</span></label>
                        <select class="form-select" id="course_id" name="course_id" required>
                            <option value="">Select course</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?= (int) $course['id'] ?>"
                                    <?= $courseId === (int) $course['id'] ? 'selected' : '' ?>>
                                    <?= e($course['title']) ?> (<?= e($course['code']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="trainer_id" class="form-label fw-medium">Trainer</label>
                        <select class="form-select" id="trainer_id" name="trainer_id">
                            <option value="">No trainer assigned</option>
                            <?php foreach ($trainers as $trainer): ?>
                                <?php
                                $label = Trainer::displayName($trainer);
                                ?>
                                <option value="<?= (int) $trainer['id'] ?>"
                                    <?= $trainerId === (int) $trainer['id'] ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="branch_id" class="form-label fw-medium">Branch</label>
                        <select class="form-select" id="branch_id" name="branch_id">
                            <option value="">No branch</option>
                            <?php foreach ($branches as $branch): ?>
                                <option value="<?= (int) $branch['id'] ?>"
                                    <?= $branchId === (int) $branch['id'] ? 'selected' : '' ?>>
                                    <?= e($branch['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="status" class="form-label fw-medium">Status</label>
                        <select class="form-select" id="status" name="status">
                            <?php foreach (['upcoming', 'running', 'completed', 'cancelled'] as $opt): ?>
                                <option value="<?= $opt ?>" <?= $status === $opt ? 'selected' : '' ?>>
                                    <?= ucfirst($opt) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="capacity" class="form-label fw-medium">Capacity</label>
                        <input type="number" class="form-control" id="capacity" name="capacity"
                               value="<?= e((string) $capacity) ?>" min="1" step="1"
                               placeholder="Max students">
                    </div>

                    <div class="col-md-6">
                        <label for="start_date" class="form-label fw-medium">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date"
                               value="<?= e($startDate) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="end_date" class="form-label fw-medium">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date"
                               value="<?= e($endDate) ?>">
                    </div>

                    <div class="col-12">
                        <label for="schedule" class="form-label fw-medium">Class Schedule</label>
                        <textarea class="form-control" id="schedule" name="schedule" rows="2"
                                  placeholder="e.g. Mon, Wed, Fri — 7:00 PM to 9:00 PM"><?= e($schedule) ?></textarea>
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Batch' : 'Create Batch' ?>
                        </button>
                        <a href="<?= e($backUrl) ?>" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
