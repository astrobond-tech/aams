<?php
$isEdit = !empty($question);
$formAction = $isEdit ? base_url('/questions/update') : base_url('/questions');
$old = $old ?? [];

$categoryId = (int) ($old['category_id'] ?? ($question['category_id'] ?? 0));
$subject = $old['subject'] ?? ($question['subject'] ?? '');
$questionText = $old['question_text'] ?? ($question['question_text'] ?? '');
$questionType = $old['question_type'] ?? ($question['question_type'] ?? 'mcq');
$difficulty = $old['difficulty'] ?? ($question['difficulty'] ?? 'medium');
$marks = $old['marks'] ?? ($question['marks'] ?? '1.00');

$formOptions = $old['options'] ?? $options ?? [];
if ($questionType === 'true_false' && empty($formOptions)) {
    $formOptions = [
        ['option_text' => 'True', 'is_correct' => 0],
        ['option_text' => 'False', 'is_correct' => 0],
    ];
}
while (count($formOptions) < 4) {
    $formOptions[] = ['option_text' => '', 'is_correct' => 0];
}
$correctIndex = 0;
foreach ($formOptions as $i => $opt) {
    if (!empty($opt['is_correct'])) { $correctIndex = $i; break; }
}
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= $isEdit ? 'Edit Question' : 'Create Question' ?></h1>
            <p class="text-muted mb-0">Add question details and answer options for MCQ / True-False.</p>
        </div>
        <a href="<?= e(base_url('/questions')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>

    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>" id="questionForm">
                <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $question['id'] ?>"><?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-medium">Question Text <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="question_text" rows="3" required><?= e($questionText) ?></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Subject</label>
                        <input type="text" class="form-control" name="subject" value="<?= e($subject) ?>" placeholder="e.g. PHP Basics">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-medium">Type</label>
                        <select class="form-select" name="question_type" id="question_type">
                            <?php foreach (['mcq','true_false','short_answer','image','file'] as $t): ?>
                                <option value="<?= $t ?>" <?= $questionType === $t ? 'selected' : '' ?>><?= e(Question::typeLabel($t)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-medium">Difficulty</label>
                        <select class="form-select" name="difficulty">
                            <?php foreach (['easy','medium','hard'] as $d): ?>
                                <option value="<?= $d ?>" <?= $difficulty === $d ? 'selected' : '' ?>><?= ucfirst($d) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-medium">Marks</label>
                        <input type="number" class="form-control" name="marks" value="<?= e((string) $marks) ?>" min="0.01" step="0.01">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-medium">Category</label>
                        <select class="form-select" name="category_id">
                            <option value="">None</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int) $cat['id'] ?>" <?= $categoryId === (int) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12" id="optionsBlock">
                        <hr>
                        <h6 class="fw-semibold mb-3">Answer Options</h6>
                        <?php foreach ($formOptions as $i => $opt): ?>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><input type="radio" name="correct_option" value="<?= $i ?>" <?= $correctIndex === $i ? 'checked' : '' ?>></span>
                                <input type="text" class="form-control" name="option_text[]" value="<?= e($opt['option_text'] ?? '') ?>" placeholder="Option <?= $i + 1 ?>">
                            </div>
                        <?php endforeach; ?>
                        <div class="form-text">Select the radio button for the correct answer. True/False uses first two options.</div>
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update' : 'Create' ?> Question</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('question_type').addEventListener('change', function () {
    const show = ['mcq', 'true_false'].includes(this.value);
    document.getElementById('optionsBlock').style.display = show ? '' : 'none';
});
document.getElementById('question_type').dispatchEvent(new Event('change'));
</script>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php';
