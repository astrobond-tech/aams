<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Payments</h1>
            <p class="text-muted mb-0">Track fee collections and transaction records.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2"><?= (int) ($counts['all'] ?? 0) ?> total</span>
            <a href="<?= e(base_url('/payments/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Record Payment
            </a>
        </div>
    </div>

    <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <ul class="nav nav-pills mb-3 gap-2 flex-wrap">
        <?php
        $tabs = [
            ''          => ['label' => 'All', 'count' => $counts['all'] ?? 0],
            'completed' => ['label' => 'Completed', 'count' => $counts['completed'] ?? 0],
            'pending'   => ['label' => 'Pending', 'count' => $counts['pending'] ?? 0],
            'failed'    => ['label' => 'Failed', 'count' => $counts['failed'] ?? 0],
            'refunded'  => ['label' => 'Refunded', 'count' => $counts['refunded'] ?? 0],
        ];
        foreach ($tabs as $key => $tab):
            $params = [];
            if ($key !== '') $params[] = 'status=' . $key;
            if ($studentId > 0) $params[] = 'student_id=' . $studentId;
            if ($invoiceId > 0) $params[] = 'invoice_id=' . $invoiceId;
            $qs = $params !== [] ? '?' . implode('&', $params) : '';
        ?>
            <li class="nav-item">
                <a class="nav-link <?= ($filter ?? '') === $key ? 'active' : '' ?>" href="<?= e(base_url('/payments' . $qs)) ?>">
                    <?= e($tab['label']) ?>
                    <span class="badge <?= ($filter ?? '') === $key ? 'bg-light text-dark' : 'bg-secondary-subtle text-secondary' ?> ms-1"><?= (int) $tab['count'] ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($payments)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-cash-stack display-6 d-block mb-3"></i>
                    <p class="mb-0">No payments found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Student</th>
                                <th>Invoice</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $p): ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $p['id'] ?></td>
                                    <td class="small"><?= e(date('M j, Y', strtotime($p['paid_at']))) ?></td>
                                    <td>
                                        <?php if (!empty($p['student_code'])): ?>
                                            <div><?= e(trim(($p['first_name'] ?? '') . ' ' . ($p['last_name'] ?? ''))) ?></div>
                                            <div class="small text-muted"><?= e($p['student_code']) ?></div>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small">
                                        <?php if (!empty($p['invoice_no'])): ?>
                                            <a href="<?= e(base_url('/invoices/show?id=' . (int) $p['invoice_id'])) ?>"><?= e($p['invoice_no']) ?></a>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold">৳<?= number_format((float) $p['amount'], 2) ?></td>
                                    <td><?= e(Payment::methodLabel($p['method'])) ?></td>
                                    <td><span class="badge <?= e(Payment::statusBadgeClass($p['status'])) ?>"><?= e(Payment::statusLabel($p['status'])) ?></span></td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/payments/edit?id=' . (int) $p['id'])) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="<?= e(base_url('/payments/delete')) ?>" class="d-inline" onsubmit="return confirm('Delete this payment?');">
                                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                            <input type="hidden" name="return_url" value="/payments">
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
