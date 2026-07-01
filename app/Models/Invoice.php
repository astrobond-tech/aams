<?php

class Invoice
{
    public static function allAdmin(?string $status = null, ?int $studentId = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT i.*,
                       s.student_code, s.first_name, s.last_name, s.email AS student_email,
                       (SELECT COUNT(*) FROM payments p WHERE p.invoice_id = i.id) AS payment_count
                FROM invoices i
                INNER JOIN students s ON s.id = i.student_id
                WHERE 1=1';

        $params = [];

        if ($status !== null && $status !== '') {
            $sql .= ' AND i.status = :status';
            $params[':status'] = $status;
        }

        if ($studentId !== null && $studentId > 0) {
            $sql .= ' AND i.student_id = :student_id';
            $params[':student_id'] = $studentId;
        }

        $sql .= ' ORDER BY i.issued_at DESC, i.id DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT i.*,
                    s.student_code, s.first_name, s.last_name, s.email AS student_email, s.phone AS student_phone
             FROM invoices i
             INNER JOIN students s ON s.id = i.student_id
             WHERE i.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $invoice = $stmt->fetch();

        return $invoice ?: null;
    }

    public static function statusCounts(): array
    {
        $db = Database::connect();

        $rows = $db->query(
            'SELECT status, COUNT(*) AS total FROM invoices GROUP BY status'
        )->fetchAll();

        $counts = ['unpaid' => 0, 'partial' => 0, 'paid' => 0, 'cancelled' => 0];

        foreach ($rows as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        $counts['all'] = array_sum($counts);

        return $counts;
    }

    public static function openForStudent(int $studentId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT id, invoice_no, total_amount, paid_amount, due_amount, status
             FROM invoices
             WHERE student_id = :student_id AND status IN ("unpaid", "partial")
             ORDER BY issued_at DESC, id DESC'
        );
        $stmt->execute([':student_id' => $studentId]);

        return $stmt->fetchAll();
    }

    public static function invoiceNoExists(string $invoiceNo, ?int $exceptId = null): bool
    {
        $db = Database::connect();

        $sql = 'SELECT id FROM invoices WHERE invoice_no = :invoice_no';
        $params = [':invoice_no' => $invoiceNo];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function nextInvoiceNo(): string
    {
        $db = Database::connect();
        $prefix = 'INV-' . date('Y') . '-';

        $stmt = $db->prepare(
            'SELECT invoice_no FROM invoices WHERE invoice_no LIKE :prefix ORDER BY id DESC LIMIT 1'
        );
        $stmt->execute([':prefix' => $prefix . '%']);
        $last = $stmt->fetchColumn();

        $next = 1;

        if ($last !== false && preg_match('/-(\d+)$/', (string) $last, $m)) {
            $next = (int) $m[1] + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO invoices
                (invoice_no, student_id, total_amount, paid_amount, status, issued_at, due_date)
             VALUES
                (:invoice_no, :student_id, :total_amount, :paid_amount, :status, :issued_at, :due_date)'
        );

        return $stmt->execute([
            ':invoice_no'    => $data['invoice_no'],
            ':student_id'    => $data['student_id'],
            ':total_amount'  => $data['total_amount'],
            ':paid_amount'   => $data['paid_amount'] ?? '0.00',
            ':status'        => $data['status'],
            ':issued_at'     => $data['issued_at'],
            ':due_date'      => $data['due_date'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE invoices SET
                invoice_no = :invoice_no,
                student_id = :student_id,
                total_amount = :total_amount,
                status = :status,
                issued_at = :issued_at,
                due_date = :due_date
             WHERE id = :id'
        );

        return $stmt->execute([
            ':invoice_no'   => $data['invoice_no'],
            ':student_id'   => $data['student_id'],
            ':total_amount' => $data['total_amount'],
            ':status'       => $data['status'],
            ':issued_at'    => $data['issued_at'],
            ':due_date'     => $data['due_date'],
            ':id'           => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM invoices WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    public static function hasPayments(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT COUNT(*) FROM payments WHERE invoice_id = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public static function recalculateFromPayments(int $invoiceId): void
    {
        $db = Database::connect();

        $invoice = self::find($invoiceId);

        if ($invoice === null || $invoice['status'] === 'cancelled') {
            return;
        }

        $stmt = $db->prepare(
            'SELECT COALESCE(SUM(amount), 0) FROM payments
             WHERE invoice_id = :invoice_id AND status = "completed"'
        );
        $stmt->execute([':invoice_id' => $invoiceId]);
        $paid = (float) $stmt->fetchColumn();
        $total = (float) $invoice['total_amount'];

        $status = self::computeStatus($total, $paid);

        $update = $db->prepare(
            'UPDATE invoices SET paid_amount = :paid_amount, status = :status WHERE id = :id'
        );
        $update->execute([
            ':paid_amount' => number_format($paid, 2, '.', ''),
            ':status'      => $status,
            ':id'          => $invoiceId,
        ]);
    }

    public static function computeStatus(float $total, float $paid): string
    {
        if ($total <= 0) {
            return $paid > 0 ? 'paid' : 'unpaid';
        }

        if ($paid <= 0) {
            return 'unpaid';
        }

        if ($paid >= $total) {
            return 'paid';
        }

        return 'partial';
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'unpaid'    => 'Unpaid',
            'partial'   => 'Partial',
            'paid'      => 'Paid',
            'cancelled' => 'Cancelled',
            default     => ucfirst($status),
        };
    }

    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            'paid'      => 'bg-success-subtle text-success',
            'partial'   => 'bg-warning-subtle text-warning',
            'cancelled' => 'bg-secondary-subtle text-secondary',
            default     => 'bg-danger-subtle text-danger',
        };
    }
}
