<?php

class Payment
{
    public static function allAdmin(?string $status = null, ?int $studentId = null, ?int $invoiceId = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT p.*,
                       s.student_code, s.first_name, s.last_name,
                       i.invoice_no,
                       b.title AS batch_title
                FROM payments p
                LEFT JOIN students s ON s.id = p.student_id
                LEFT JOIN invoices i ON i.id = p.invoice_id
                LEFT JOIN enrollments e ON e.id = p.enrollment_id
                LEFT JOIN batches b ON b.id = e.batch_id
                WHERE 1=1';

        $params = [];

        if ($status !== null && $status !== '') {
            $sql .= ' AND p.status = :status';
            $params[':status'] = $status;
        }

        if ($studentId !== null && $studentId > 0) {
            $sql .= ' AND p.student_id = :student_id';
            $params[':student_id'] = $studentId;
        }

        if ($invoiceId !== null && $invoiceId > 0) {
            $sql .= ' AND p.invoice_id = :invoice_id';
            $params[':invoice_id'] = $invoiceId;
        }

        $sql .= ' ORDER BY p.paid_at DESC, p.id DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function forInvoice(int $invoiceId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT * FROM payments WHERE invoice_id = :invoice_id ORDER BY paid_at DESC, id DESC'
        );
        $stmt->execute([':invoice_id' => $invoiceId]);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT p.*,
                    s.student_code, s.first_name, s.last_name,
                    i.invoice_no, i.total_amount AS invoice_total
             FROM payments p
             LEFT JOIN students s ON s.id = p.student_id
             LEFT JOIN invoices i ON i.id = p.invoice_id
             WHERE p.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $payment = $stmt->fetch();

        return $payment ?: null;
    }

    public static function statusCounts(): array
    {
        $db = Database::connect();

        $rows = $db->query(
            'SELECT status, COUNT(*) AS total FROM payments GROUP BY status'
        )->fetchAll();

        $counts = ['pending' => 0, 'completed' => 0, 'failed' => 0, 'refunded' => 0];

        foreach ($rows as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        $counts['all'] = array_sum($counts);

        return $counts;
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $db->beginTransaction();

        try {
            $stmt = $db->prepare(
                'INSERT INTO payments
                    (student_id, enrollment_id, invoice_id, amount, method,
                     transaction_reference, paid_at, status)
                 VALUES
                    (:student_id, :enrollment_id, :invoice_id, :amount, :method,
                     :transaction_reference, :paid_at, :status)'
            );

            $stmt->execute([
                ':student_id'            => $data['student_id'],
                ':enrollment_id'         => $data['enrollment_id'],
                ':invoice_id'            => $data['invoice_id'],
                ':amount'                => $data['amount'],
                ':method'                => $data['method'],
                ':transaction_reference' => $data['transaction_reference'],
                ':paid_at'               => $data['paid_at'],
                ':status'                => $data['status'],
            ]);

            if (!empty($data['invoice_id'])) {
                Invoice::recalculateFromPayments((int) $data['invoice_id']);
            }

            $db->commit();

            return true;
        } catch (Throwable $e) {
            $db->rollBack();

            return false;
        }
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $existing = self::find($id);

        if ($existing === null) {
            return false;
        }

        $db->beginTransaction();

        try {
            $stmt = $db->prepare(
                'UPDATE payments SET
                    student_id = :student_id,
                    enrollment_id = :enrollment_id,
                    invoice_id = :invoice_id,
                    amount = :amount,
                    method = :method,
                    transaction_reference = :transaction_reference,
                    paid_at = :paid_at,
                    status = :status
                 WHERE id = :id'
            );

            $stmt->execute([
                ':student_id'            => $data['student_id'],
                ':enrollment_id'         => $data['enrollment_id'],
                ':invoice_id'            => $data['invoice_id'],
                ':amount'                => $data['amount'],
                ':method'                => $data['method'],
                ':transaction_reference' => $data['transaction_reference'],
                ':paid_at'               => $data['paid_at'],
                ':status'                => $data['status'],
                ':id'                    => $id,
            ]);

            $invoiceIds = array_filter([
                (int) ($existing['invoice_id'] ?? 0),
                (int) ($data['invoice_id'] ?? 0),
            ]);

            foreach (array_unique($invoiceIds) as $invoiceId) {
                if ($invoiceId > 0) {
                    Invoice::recalculateFromPayments($invoiceId);
                }
            }

            $db->commit();

            return true;
        } catch (Throwable $e) {
            $db->rollBack();

            return false;
        }
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $existing = self::find($id);

        if ($existing === null) {
            return false;
        }

        $db->beginTransaction();

        try {
            $stmt = $db->prepare('DELETE FROM payments WHERE id = :id');
            $stmt->execute([':id' => $id]);

            if (!empty($existing['invoice_id'])) {
                Invoice::recalculateFromPayments((int) $existing['invoice_id']);
            }

            $db->commit();

            return true;
        } catch (Throwable $e) {
            $db->rollBack();

            return false;
        }
    }

    public static function methods(): array
    {
        return ['cash', 'bank', 'bkash', 'nagad', 'rocket', 'card', 'online'];
    }

    public static function statuses(): array
    {
        return ['pending', 'completed', 'failed', 'refunded'];
    }

    public static function methodLabel(string $method): string
    {
        return match ($method) {
            'bkash'  => 'bKash',
            'nagad'  => 'Nagad',
            'rocket' => 'Rocket',
            default  => ucfirst($method),
        };
    }

    public static function statusLabel(string $status): string
    {
        return ucfirst($status);
    }

    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            'completed' => 'bg-success-subtle text-success',
            'pending'   => 'bg-warning-subtle text-warning',
            'refunded'  => 'bg-info-subtle text-info',
            default     => 'bg-danger-subtle text-danger',
        };
    }
}
