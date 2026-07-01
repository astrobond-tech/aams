<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Exam Questions</h1>
            <p class="text-muted mb-0"><?= e($exam['title']) ?> — assign questions and marks.</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">Assigned: <?= e(number_format($totalMarks, 2)) ?> marks</span>
            <a href="<?= e(base_url('/exams')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Exams</a>
        </div>
    </div>

    <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-3">Add Question</h5>
                    <form method="POST" action="<?= e(base_url('/exams/questions/add')) ?>">
                        <input type="hidden" name="exam_id" value="<?= (int) $exam['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Question</label>
                            <select class="form-select" name="question_id" required>
                                <option value="">Select question</option>
                                <?php foreach ($questionOptions as $q): ?>
                                    <option value="<?= (int) $q['id'] ?>">
                                        #<?= (int) $q['id'] ?> — <?= e(mb_strimwidth($q['question_text'], 0, 60, '...')) ?>
                                        (<?= e(Question::typeLabel($q['question_type'])) ?>, <?= e($q['marks']) ?>m)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Marks (override)</label>
                            <input type="number" class="form-control" name="marks" min="0.01" step="0.01" placeholder="Uses question default">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Order</label>
                            <input type="number" class="form-control" name="order_index" min="1" placeholder="Auto">
                        </div>
                        <button type="submit" class="btn btn-accent w-100"><i class="bi bi-plus-lg me-1"></i>Add to Exam</button>
                    </form>
                    <hr>
                    <p class="small text-muted mb-0">
                        <a href="<?= e(base_url('/questions/create')) ?>">Create new question</a> if not in the bank.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <?php if (empty($examQuestions)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-list-check display-6 d-block mb-3"></i>
                            <p class="mb-0">No questions assigned yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 admin-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Order</th>
                                        <th>Question</th>
                                        <th>Type</th>
                                        <th>Marks</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($examQuestions as $i => $eq): ?>
                                        <tr>
                                            <td class="text-muted"><?= $i + 1 ?></td>
                                            <td><?= e($eq['order_index'] ?? '—') ?></td>
                                            <td style="max-width:360px;">
                                                <div class="small"><?= e($eq['question_text']) ?></div>
                                                <?php if (!empty($eq['subject'])): ?><div class="text-muted small"><?= e($eq['subject']) ?></div><?php endif; ?>
                                            </td>
                                            <td><span class="badge bg-light text-dark"><?= e(Question::typeLabel($eq['question_type'])) ?></span></td>
                                            <td class="fw-semibold"><?= e($eq['marks']) ?></td>
                                            <td class="text-end">
                                                <form method="POST" action="<?= e(base_url('/exams/questions/remove')) ?>" class="d-inline" onsubmit="return confirm('Remove this question?');">
                                                    <input type="hidden" name="exam_id" value="<?= (int) $exam['id'] ?>">
                                                    <input type="hidden" name="id" value="<?= (int) $eq['id'] ?>">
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
