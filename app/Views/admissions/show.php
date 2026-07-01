<?php
$app = $application;
$statusClass = match ($app['status']) {
    'pending'  => 'warning',
    'accepted' => 'success',
    'rejected' => 'danger',
    default    => 'secondary',
};
$documents = !empty($app['documents']) ? json_decode($app['documents'], true) : null;
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Application #<?= (int) $app['id'] ?></h1>
            <p class="text-muted mb-0"><?= e($app['student_name']) ?></p>
        </div>
        <a href="<?= e(base_url('/admissions')) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Admissions
        </a>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-3">Applicant Details</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Full Name</p>
                            <p class="fw-medium mb-0"><?= e($app['student_name']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Status</p>
                            <span class="badge bg-<?= $statusClass ?>-subtle text-<?= $statusClass ?>">
                                <?= e(ucfirst($app['status'])) ?>
                            </span>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Email</p>
                            <p class="mb-0"><?= e($app['email'] ?? '—') ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Phone</p>
                            <p class="mb-0"><?= e($app['phone'] ?? '—') ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Preferred Course</p>
                            <p class="mb-0">
                                <?php if (!empty($app['course_title'])): ?>
                                    <?= e($app['course_title']) ?> (<?= e($app['course_code']) ?>)
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Preferred Branch</p>
                            <p class="mb-0"><?= e($app['branch_name'] ?? '—') ?></p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Submitted At</p>
                            <p class="mb-0">
                                <?= !empty($app['submitted_at']) ? e(date('M j, Y g:i A', strtotime($app['submitted_at']))) : '—' ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Assigned Student</p>
                            <p class="mb-0">
                                <?php if (!empty($app['assigned_student_code'])): ?>
                                    <?= e(trim(($app['assigned_first_name'] ?? '') . ' ' . ($app['assigned_last_name'] ?? ''))) ?>
                                    (<?= e($app['assigned_student_code']) ?>)
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (is_array($documents) && !empty($documents)): ?>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-semibold mb-3">Documents</h5>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($documents as $doc): ?>
                                <li class="small mb-1"><i class="bi bi-file-earmark me-1"></i><?= e(is_string($doc) ? $doc : json_encode($doc)) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-3">Update Status</h5>
                    <form method="POST" action="<?= e(base_url('/admissions/status')) ?>">
                        <input type="hidden" name="id" value="<?= (int) $app['id'] ?>">
                        <div class="mb-3">
                            <select class="form-select" name="status" required>
                                <?php foreach (['pending', 'accepted', 'rejected'] as $status): ?>
                                    <option value="<?= $status ?>" <?= $app['status'] === $status ? 'selected' : '' ?>>
                                        <?= ucfirst($status) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-accent w-100">
                            <i class="bi bi-check-lg me-1"></i>Save Status
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-3 text-danger">Danger Zone</h5>
                    <form method="POST" action="<?= e(base_url('/admissions/delete')) ?>"
                          onsubmit="return confirm('Delete this application permanently?');">
                        <input type="hidden" name="id" value="<?= (int) $app['id'] ?>">
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash me-1"></i>Delete Application
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
