<?php
$isEdit = !empty($enrollment);
$formAction = $isEdit ? base_url('/enrollments/update') : base_url('/enrollments');
$pageHeading = $isEdit ? 'Edit Enrollment' : 'Create Enrollment';
$pageSub = $isEdit ? 'Update enrollment status and grade.' : 'Enroll a student into a batch.';
$backUrl = base_url('/enrollments');

$studentId = (int) ($old['student_id'] ?? ($enrollment['student_id'] ?? 0));
$batchId = (int) ($old['batch_id'] ?? ($enrollment['batch_id'] ?? 0));
$status = $old['status'] ?? ($enrollment['status'] ?? 'enrolled');
$finalGrade = $old['final_grade'] ?? ($enrollment['final_grade'] ?? '');
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0"><?= e($pageSub) ?></p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Enrollments
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $enrollment['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="student_id" class="form-label fw-medium">Student <span class="text-danger">*</span></label>
                        <select class="form-select" id="student_id" name="student_id" required>
                            <option value="">Select student</option>
                            <?php foreach ($students as $student): ?>
                                <?php
                                $label = Student::displayName($student) . ' (' . $student['student_code'] . ')';
                                ?>
                                <option value="<?= (int) $student['id'] ?>"
                                    <?= $studentId === (int) $student['id'] ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="batch_id" class="form-label fw-medium">Batch <span class="text-danger">*</span></label>
                        <select class="form-select" id="batch_id" name="batch_id" required>
                            <option value="">Select batch</option>
                            <?php foreach ($batches as $batch): ?>
                                <option value="<?= (int) $batch['id'] ?>"
                                    <?= $batchId === (int) $batch['id'] ? 'selected' : '' ?>>
                                    <?= e($batch['title']) ?> (<?= e($batch['batch_code']) ?>) — <?= e($batch['course_title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-medium">Status</label>
                        <select class="form-select" id="status" name="status">
                            <?php foreach (['enrolled', 'completed', 'dropped'] as $opt): ?>
                                <option value="<?= $opt ?>" <?= $status === $opt ? 'selected' : '' ?>>
                                    <?= ucfirst($opt) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="final_grade" class="form-label fw-medium">Final Grade</label>
                        <input type="number" class="form-control" id="final_grade" name="final_grade"
                               value="<?= e((string) $finalGrade) ?>" min="0" max="100" step="0.01"
                               placeholder="0–100">
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Enrollment' : 'Create Enrollment' ?>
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
