<?php
$isEdit = !empty($student);
$formAction = $isEdit ? base_url('/students/update') : base_url('/students');
$pageHeading = $isEdit ? 'Edit Student' : 'Create Student';
$pageSub = $isEdit ? 'Update student profile and enrollment details.' : 'Register a new student.';
$backUrl = base_url('/students');

$userId = (int) ($old['user_id'] ?? ($student['user_id'] ?? 0));
$studentCode = $old['student_code'] ?? ($student['student_code'] ?? '');
$firstName = $old['first_name'] ?? ($student['first_name'] ?? '');
$lastName = $old['last_name'] ?? ($student['last_name'] ?? '');
$dob = $old['dob'] ?? ($student['dob'] ?? '');
$gender = $old['gender'] ?? ($student['gender'] ?? '');
$phone = $old['phone'] ?? ($student['phone'] ?? '');
$email = $old['email'] ?? ($student['email'] ?? '');
$admissionDate = $old['admission_date'] ?? ($student['admission_date'] ?? '');
$currentStatus = $old['current_status'] ?? ($student['current_status'] ?? 'active');
$branchId = (int) ($old['branch_id'] ?? ($student['branch_id'] ?? 0));
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0"><?= e($pageSub) ?></p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Students
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="student_code" class="form-label fw-medium">Student Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="student_code" name="student_code"
                               value="<?= e($studentCode) ?>" required maxlength="50" autofocus
                               placeholder="e.g. STU-2026-001">
                    </div>
                    <div class="col-md-4">
                        <label for="first_name" class="form-label fw-medium">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name"
                               value="<?= e($firstName) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="last_name" class="form-label fw-medium">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name"
                               value="<?= e($lastName) ?>">
                    </div>

                    <div class="col-md-4">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= e($email) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="phone" class="form-label fw-medium">Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone"
                               value="<?= e($phone) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="gender" class="form-label fw-medium">Gender</label>
                        <select class="form-select" id="gender" name="gender">
                            <option value="">Not specified</option>
                            <?php foreach (['male', 'female', 'other'] as $opt): ?>
                                <option value="<?= $opt ?>" <?= $gender === $opt ? 'selected' : '' ?>>
                                    <?= ucfirst($opt) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="dob" class="form-label fw-medium">Date of Birth</label>
                        <input type="date" class="form-control" id="dob" name="dob"
                               value="<?= e($dob) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="admission_date" class="form-label fw-medium">Admission Date</label>
                        <input type="date" class="form-control" id="admission_date" name="admission_date"
                               value="<?= e($admissionDate) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="current_status" class="form-label fw-medium">Status</label>
                        <select class="form-select" id="current_status" name="current_status">
                            <?php foreach (['active', 'completed', 'dropped', 'inactive'] as $opt): ?>
                                <option value="<?= $opt ?>" <?= $currentStatus === $opt ? 'selected' : '' ?>>
                                    <?= ucfirst($opt) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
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
                    <div class="col-md-6">
                        <label for="user_id" class="form-label fw-medium">Linked User Account</label>
                        <select class="form-select" id="user_id" name="user_id">
                            <option value="">No linked user</option>
                            <?php foreach ($users as $user): ?>
                                <?php
                                $label = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
                                $label = $label !== '' ? $label . ' (@' . $user['username'] . ')' : $user['username'];
                                ?>
                                <option value="<?= (int) $user['id'] ?>"
                                    <?= $userId === (int) $user['id'] ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Optional login account for student portal access.</div>
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Student' : 'Create Student' ?>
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
