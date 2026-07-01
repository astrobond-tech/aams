<?php
$isEdit = !empty($invoice);
$formAction = $isEdit ? base_url('/invoices/update') : base_url('/invoices');
$pageHeading = $isEdit ? 'Edit Invoice' : 'Create Invoice';
$backUrl = $isEdit ? base_url('/invoices/show?id=' . (int) $invoice['id']) : base_url('/invoices');

$invoiceNo = $old['invoice_no'] ?? ($invoice['invoice_no'] ?? $suggestedNo);
$studentId = (int) ($old['student_id'] ?? ($invoice['student_id'] ?? $presetStudentId));
$totalAmount = $old['total_amount'] ?? ($invoice['total_amount'] ?? '');
$status = $old['status'] ?? ($invoice['status'] ?? 'unpaid');
$issuedAt = $old['issued_at'] ?? ($invoice['issued_at'] ?? date('Y-m-d'));
$dueDate = $old['due_date'] ?? ($invoice['due_date'] ?? '');
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0">Bill a student for course fees or other charges.</p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>

    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>">
                <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $invoice['id'] ?>"><?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="invoice_no" class="form-label fw-medium">Invoice No <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="invoice_no" name="invoice_no" value="<?= e($invoiceNo) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="student_id" class="form-label fw-medium">Student <span class="text-danger">*</span></label>
                        <select class="form-select" id="student_id" name="student_id" required <?= $isEdit && (float) ($invoice['paid_amount'] ?? 0) > 0 ? 'disabled' : '' ?>>
                            <option value="">Select student</option>
                            <?php foreach ($students as $s): ?>
                                <option value="<?= (int) $s['id'] ?>" <?= $studentId === (int) $s['id'] ? 'selected' : '' ?>>
                                    <?= e(Student::displayName($s)) ?> (<?= e($s['student_code']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($isEdit && (float) ($invoice['paid_amount'] ?? 0) > 0): ?>
                            <input type="hidden" name="student_id" value="<?= (int) $studentId ?>">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label for="total_amount" class="form-label fw-medium">Total Amount (৳) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="total_amount" name="total_amount"
                               value="<?= e((string) $totalAmount) ?>" min="0" step="0.01" required>
                        <?php if ($isEdit && (float) ($invoice['paid_amount'] ?? 0) > 0): ?>
                            <div class="form-text">Paid so far: ৳<?= number_format((float) $invoice['paid_amount'], 2) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label for="issued_at" class="form-label fw-medium">Issue Date</label>
                        <input type="date" class="form-control" id="issued_at" name="issued_at" value="<?= e($issuedAt) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="due_date" class="form-label fw-medium">Due Date</label>
                        <input type="date" class="form-control" id="due_date" name="due_date" value="<?= e($dueDate) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="status" class="form-label fw-medium">Status</label>
                        <select class="form-select" id="status" name="status">
                            <?php foreach (['unpaid', 'partial', 'paid', 'cancelled'] as $st): ?>
                                <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e(Invoice::statusLabel($st)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($isEdit && (float) ($invoice['paid_amount'] ?? 0) > 0 && $status !== 'cancelled'): ?>
                            <div class="form-text">Payment status auto-updates from recorded payments unless cancelled.</div>
                        <?php endif; ?>
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Invoice' : 'Create Invoice' ?></button>
                        <a href="<?= e($backUrl) ?>" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php';
