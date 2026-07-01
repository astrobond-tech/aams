<?php
$isEdit = !empty($payment);
$formAction = $isEdit ? base_url('/payments/update') : base_url('/payments');
$pageHeading = $isEdit ? 'Edit Payment' : 'Record Payment';
$backUrl = !empty($presetInvoice) ? base_url('/invoices/show?id=' . (int) $presetInvoice['id']) : base_url('/payments');

$studentId = (int) ($old['student_id'] ?? ($payment['student_id'] ?? $presetStudentId));
$enrollmentId = (int) ($old['enrollment_id'] ?? ($payment['enrollment_id'] ?? 0));
$invoiceId = (int) ($old['invoice_id'] ?? ($payment['invoice_id'] ?? $presetInvoiceId));
$amount = $old['amount'] ?? ($payment['amount'] ?? '');
$method = $old['method'] ?? ($payment['method'] ?? 'cash');
$transactionRef = $old['transaction_reference'] ?? ($payment['transaction_reference'] ?? '');
$paidAt = $old['paid_at'] ?? ($payment['paid_at'] ?? date('Y-m-d H:i:s'));
$status = $old['status'] ?? ($payment['status'] ?? 'completed');

if (str_contains($paidAt, ' ')) {
    $paidAtLocal = date('Y-m-d\TH:i', strtotime($paidAt));
} else {
    $paidAtLocal = $paidAt;
}

$createBase = base_url('/payments/create');
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0">Record cash, mobile banking, or online fee payments.</p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>

    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <?php if (!empty($presetInvoice)): ?>
        <div class="alert alert-info py-2">
            Applying payment to invoice <strong><?= e($presetInvoice['invoice_no']) ?></strong>
            — due ৳<?= number_format((float) $presetInvoice['due_amount'], 2) ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>">
                <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $payment['id'] ?>"><?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="student_id" class="form-label fw-medium">Student</label>
                        <?php if (!empty($presetInvoice)): ?>
                            <input type="hidden" name="student_id" value="<?= (int) $studentId ?>">
                            <input type="text" class="form-control" disabled
                                   value="<?= e(trim(($presetInvoice['first_name'] ?? '') . ' ' . ($presetInvoice['last_name'] ?? ''))) ?>">
                        <?php else: ?>
                        <select class="form-select" id="student_id" name="student_id"
                                onchange="window.location.href='<?= e($createBase) ?>?student_id=' + this.value">
                            <option value="">Optional</option>
                            <?php foreach ($students as $s): ?>
                                <option value="<?= (int) $s['id'] ?>" <?= $studentId === (int) $s['id'] ? 'selected' : '' ?>>
                                    <?= e(Student::displayName($s)) ?> (<?= e($s['student_code']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label for="invoice_id" class="form-label fw-medium">Invoice</label>
                        <?php if (!empty($presetInvoice)): ?>
                            <input type="hidden" name="invoice_id" value="<?= (int) $invoiceId ?>">
                            <input type="text" class="form-control" disabled value="<?= e($presetInvoice['invoice_no']) ?>">
                        <?php else: ?>
                        <select class="form-select" id="invoice_id" name="invoice_id">
                            <option value="">No invoice</option>
                            <?php foreach ($invoices as $inv): ?>
                                <option value="<?= (int) $inv['id'] ?>" <?= $invoiceId === (int) $inv['id'] ? 'selected' : '' ?>>
                                    <?= e($inv['invoice_no']) ?> — due ৳<?= number_format((float) $inv['due_amount'], 2) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($studentId <= 0): ?>
                            <div class="form-text">Select a student to see open invoices.</div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label for="enrollment_id" class="form-label fw-medium">Enrollment</label>
                        <select class="form-select" id="enrollment_id" name="enrollment_id">
                            <option value="">Optional</option>
                            <?php foreach ($enrollments as $e): ?>
                                <?php if ($studentId > 0 && (int) $e['student_id'] !== $studentId) continue; ?>
                                <option value="<?= (int) $e['id'] ?>" <?= $enrollmentId === (int) $e['id'] ? 'selected' : '' ?>>
                                    #<?= (int) $e['id'] ?> — <?= e(Enrollment::studentDisplayName($e)) ?> / <?= e($e['batch_title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="amount" class="form-label fw-medium">Amount (৳) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="amount" name="amount"
                               value="<?= e((string) $amount) ?>" min="0.01" step="0.01" required autofocus>
                    </div>
                    <div class="col-md-4">
                        <label for="method" class="form-label fw-medium">Method</label>
                        <select class="form-select" id="method" name="method">
                            <?php foreach (Payment::methods() as $m): ?>
                                <option value="<?= e($m) ?>" <?= $method === $m ? 'selected' : '' ?>><?= e(Payment::methodLabel($m)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="status" class="form-label fw-medium">Status</label>
                        <select class="form-select" id="status" name="status">
                            <?php foreach (Payment::statuses() as $st): ?>
                                <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e(Payment::statusLabel($st)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="transaction_reference" class="form-label fw-medium">Transaction Reference</label>
                        <input type="text" class="form-control" id="transaction_reference" name="transaction_reference"
                               value="<?= e($transactionRef) ?>" placeholder="Receipt / txn ID">
                    </div>
                    <div class="col-md-6">
                        <label for="paid_at" class="form-label fw-medium">Paid At</label>
                        <input type="datetime-local" class="form-control" id="paid_at" name="paid_at"
                               value="<?= e($paidAtLocal) ?>">
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Payment' : 'Record Payment' ?>
                        </button>
                        <a href="<?= e($backUrl) ?>" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($isEdit): ?>
<script>document.getElementById('student_id')?.removeAttribute('onchange');</script>
<?php endif; ?>

<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/admin.php';
