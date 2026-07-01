<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Exams</h1>
            <p class="text-muted mb-0">Schedule exams and assign questions from the question bank.</p>
        </div>
        <a href="<?= e(base_url('/exams/create')) ?>" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg me-1"></i>Create Exam</a>
    </div>

    <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($exams)): ?>
                <div class="text-center py-5 text-muted"><i class="bi bi-ui-checks display-6 d-block mb-3"></i><p class="mb-0">No exams created yet.</p></div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Exam</th>
                                <th>Course / Batch</th>
                                <th>Type</th>
                                <th>Schedule</th>
                                <th>Questions</th>
                                <th>Marks</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($exams as $exam): ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $exam['id'] ?></td>
                                    <td class="fw-semibold"><?= e($exam['title']) ?></td>
                                    <td class="small">
                                        <div><?= e($exam['course_title'] ?? '—') ?></div>
                                        <div class="text-muted"><?= e($exam['batch_title'] ?? '') ?></div>
                                    </td>
                                    <td><span class="badge bg-primary-subtle text-primary"><?= e(Exam::typeLabel($exam['exam_type'])) ?></span></td>
                                    <td class="small text-muted">
                                        <?php if (!empty($exam['start_time'])): ?>
                                            <?= e(date('M j, Y g:i A', strtotime($exam['start_time']))) ?>
                                            <?php if (!empty($exam['duration_minutes'])): ?><br><?= (int) $exam['duration_minutes'] ?> min<?php endif; ?>
                                        <?php else: ?>—<?php endif; ?>
                                    </td>
                                    <td><span class="badge bg-info-subtle text-info"><?= (int) $exam['question_count'] ?></span></td>
                                    <td class="small">
                                        <div><?= e($exam['assigned_marks']) ?> assigned</div>
                                        <div class="text-muted">Pass: <?= e($exam['passing_mark'] ?? '—') ?></div>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/exams/questions?id=' . (int) $exam['id'])) ?>" class="btn btn-sm btn-outline-success" title="Manage Questions"><i class="bi bi-list-check"></i></a>
                                        <a href="<?= e(base_url('/exams/edit?id=' . (int) $exam['id'])) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="<?= e(base_url('/exams/delete')) ?>" class="d-inline" onsubmit="return confirm('Delete this exam?');">
                                            <input type="hidden" name="id" value="<?= (int) $exam['id'] ?>">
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
