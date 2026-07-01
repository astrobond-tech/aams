<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($invoice['invoice_no']) ?></h1>
            <p class="text-muted mb-0">
                <?= e(trim(($invoice['first_name'] ?? '') . ' ' . ($invoice['last_name'] ?? ''))) ?>
                · <?= e($invoice['student_code']) ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge <?= e(Invoice::statusBadgeClass($invoice['status'])) ?> px-3 py-2"><?= e(Invoice::statusLabel($invoice['status'])) ?></span>
            <a href="<?= e(base_url('/invoices/edit?id=' . (int) $invoice['id'])) ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
            <a href="<?= e(base_url('/invoices')) ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
        </div>
    </div>

    <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 text-center">
                    <div class="text-muted small">Total</div>
                    <div class="h4 fw-bold mb-0">৳<?= number_format((float) $invoice['total_amount'], 2) ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 text-center">
                    <div class="text-muted small">Paid</div>
                    <div class="h4 fw-bold text-success mb-0">৳<?= number_format((float) $invoice['paid_amount'], 2) ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 text-center">
                    <div class="text-muted small">Due</div>
                    <div class="h4 fw-bold text-danger mb-0">৳<?= number_format((float) $invoice['due_amount'], 2) ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="small text-muted">Issued</div>
                    <div class="fw-semibold"><?= !empty($invoice['issued_at']) ? e(date('M j, Y', strtotime($invoice['issued_at']))) : '—' ?></div>
                    <div class="small text-muted mt-2">Due</div>
                    <div class="fw-semibold"><?= !empty($invoice['due_date']) ? e(date('M j, Y', strtotime($invoice['due_date']))) : '—' ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <?php if ($invoice['status'] !== 'cancelled' && (float) $invoice['due_amount'] > 0): ?>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-3">Record Payment</h5>
                    <form method="POST" action="<?= e(base_url('/invoices/payments/add')) ?>">
                        <input type="hidden" name="invoice_id" value="<?= (int) $invoice['id'] ?>">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Amount (৳) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" name="amount" min="0.01" step="0.01"
                                   max="<?= e((string) $invoice['due_amount']) ?>" required
                                   placeholder="Max ৳<?= number_format((float) $invoice['due_amount'], 2) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Method</label>
                            <select class="form-select" name="method">
                                <?php foreach (Payment::methods() as $method): ?>
                                    <option value="<?= e($method) ?>"><?= e(Payment::methodLabel($method)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Reference</label>
                            <input type="text" class="form-control" name="transaction_reference" placeholder="Txn ID / receipt no">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Paid At</label>
                            <input type="datetime-local" class="form-control" name="paid_at"
                                   value="<?= e(date('Y-m-d\TH:i')) ?>">
                        </div>
                        <button type="submit" class="btn btn-accent w-100"><i class="bi bi-cash-coin me-1"></i>Record Payment</button>
                    </form>
                    <hr>
                    <a href="<?= e(base_url('/payments/create?invoice_id=' . (int) $invoice['id'])) ?>" class="small">Full payment form</a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="col-lg-<?= ($invoice['status'] !== 'cancelled' && (float) $invoice['due_amount'] > 0) ? '8' : '12' ?>">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-semibold mb-0">Payment History</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($payments)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-cash-stack display-6 d-block mb-3"></i>
                            <p class="mb-0">No payments recorded yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 admin-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Reference</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($payments as $p): ?>
                                        <tr>
                                            <td class="small"><?= e(date('M j, Y g:i A', strtotime($p['paid_at']))) ?></td>
                                            <td class="fw-semibold">৳<?= number_format((float) $p['amount'], 2) ?></td>
                                            <td><?= e(Payment::methodLabel($p['method'])) ?></td>
                                            <td class="small text-muted"><?= e($p['transaction_reference'] ?? '—') ?></td>
                                            <td><span class="badge <?= e(Payment::statusBadgeClass($p['status'])) ?>"><?= e(Payment::statusLabel($p['status'])) ?></span></td>
                                            <td class="text-end">
                                                <a href="<?= e(base_url('/payments/edit?id=' . (int) $p['id'])) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                                <form method="POST" action="<?= e(base_url('/payments/delete')) ?>" class="d-inline" onsubmit="return confirm('Delete this payment?');">
                                                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                                    <input type="hidden" name="return_url" value="<?= e('/invoices/show?id=' . (int) $invoice['id']) ?>">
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
