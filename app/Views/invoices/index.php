<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Invoices</h1>
            <p class="text-muted mb-0">Issue and track student fee invoices.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2"><?= (int) ($counts['all'] ?? 0) ?> total</span>
            <a href="<?= e(base_url('/invoices/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Create Invoice
            </a>
        </div>
    </div>

    <?php if (!empty($success)): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <ul class="nav nav-pills mb-3 gap-2 flex-wrap">
        <?php
        $tabs = [
            ''          => ['label' => 'All', 'count' => $counts['all'] ?? 0],
            'unpaid'    => ['label' => 'Unpaid', 'count' => $counts['unpaid'] ?? 0],
            'partial'   => ['label' => 'Partial', 'count' => $counts['partial'] ?? 0],
            'paid'      => ['label' => 'Paid', 'count' => $counts['paid'] ?? 0],
            'cancelled' => ['label' => 'Cancelled', 'count' => $counts['cancelled'] ?? 0],
        ];
        foreach ($tabs as $key => $tab):
            $params = $key !== '' ? '?status=' . $key : '';
            if ($studentId > 0) {
                $params .= ($params === '' ? '?' : '&') . 'student_id=' . $studentId;
            }
        ?>
            <li class="nav-item">
                <a class="nav-link <?= ($filter ?? '') === $key ? 'active' : '' ?>" href="<?= e(base_url('/invoices' . $params)) ?>">
                    <?= e($tab['label']) ?>
                    <span class="badge <?= ($filter ?? '') === $key ? 'bg-light text-dark' : 'bg-secondary-subtle text-secondary' ?> ms-1"><?= (int) $tab['count'] ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="<?= e(base_url('/invoices')) ?>" class="row g-2 align-items-end">
                <?php if ($filter !== ''): ?><input type="hidden" name="status" value="<?= e($filter) ?>"><?php endif; ?>
                <div class="col-md-5">
                    <label class="form-label fw-medium small mb-1">Student</label>
                    <select class="form-select form-select-sm" name="student_id">
                        <option value="">All students</option>
                        <?php foreach ($students as $s): ?>
                            <option value="<?= (int) $s['id'] ?>" <?= $studentId === (int) $s['id'] ? 'selected' : '' ?>>
                                <?= e(Student::displayName($s)) ?> (<?= e($s['student_code']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($invoices)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-receipt display-6 d-block mb-3"></i>
                    <p class="mb-0">No invoices found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Student</th>
                                <th>Total</th>
                                <th>Paid</th>
                                <th>Due</th>
                                <th>Status</th>
                                <th>Issued</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($invoices as $inv): ?>
                                <tr>
                                    <td class="fw-semibold"><?= e($inv['invoice_no']) ?></td>
                                    <td>
                                        <div><?= e(trim(($inv['first_name'] ?? '') . ' ' . ($inv['last_name'] ?? ''))) ?></div>
                                        <div class="small text-muted"><?= e($inv['student_code']) ?></div>
                                    </td>
                                    <td>৳<?= number_format((float) $inv['total_amount'], 2) ?></td>
                                    <td>৳<?= number_format((float) $inv['paid_amount'], 2) ?></td>
                                    <td class="fw-semibold">৳<?= number_format((float) $inv['due_amount'], 2) ?></td>
                                    <td><span class="badge <?= e(Invoice::statusBadgeClass($inv['status'])) ?>"><?= e(Invoice::statusLabel($inv['status'])) ?></span></td>
                                    <td class="small text-muted"><?= !empty($inv['issued_at']) ? e(date('M j, Y', strtotime($inv['issued_at']))) : '—' ?></td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/invoices/show?id=' . (int) $inv['id'])) ?>" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                                        <a href="<?= e(base_url('/invoices/edit?id=' . (int) $inv['id'])) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="<?= e(base_url('/invoices/delete')) ?>" class="d-inline" onsubmit="return confirm('Delete this invoice?');">
                                            <input type="hidden" name="id" value="<?= (int) $inv['id'] ?>">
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
