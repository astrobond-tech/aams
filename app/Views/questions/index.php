<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Question Bank</h1>
            <p class="text-muted mb-0">Create and manage exam questions with answer options.</p>
        </div>
        <a href="<?= e(base_url('/questions/create')) ?>" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add Question
        </a>
    </div>

    <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($questions)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-patch-question display-6 d-block mb-3"></i>
                    <p class="mb-0">No questions in the bank yet.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Difficulty</th>
                                <th>Marks</th>
                                <th>Used In</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($questions as $q): ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $q['id'] ?></td>
                                    <td style="max-width:320px;">
                                        <div class="fw-medium small"><?= e(mb_strimwidth($q['question_text'], 0, 120, '...')) ?></div>
                                        <?php if (!empty($q['subject'])): ?>
                                            <div class="text-muted small"><?= e($q['subject']) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($q['category_name'])): ?>
                                            <span class="badge bg-secondary-subtle text-secondary"><?= e($q['category_name']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge bg-info-subtle text-info"><?= e(Question::typeLabel($q['question_type'])) ?></span></td>
                                    <td><span class="badge bg-light text-dark"><?= e(ucfirst($q['difficulty'])) ?></span></td>
                                    <td class="fw-semibold"><?= e($q['marks']) ?></td>
                                    <td><?= (int) $q['exam_usage'] ?> exam(s)</td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/questions/edit?id=' . (int) $q['id'])) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <?php if ((int) $q['exam_usage'] === 0): ?>
                                            <form method="POST" action="<?= e(base_url('/questions/delete')) ?>" class="d-inline" onsubmit="return confirm('Delete this question?');">
                                                <input type="hidden" name="id" value="<?= (int) $q['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        <?php endif; ?>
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
