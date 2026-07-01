<?php

class Enrollment
{
    public static function allAdmin(?string $status = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT e.*,
                       s.student_code, s.first_name, s.last_name, s.email AS student_email,
                       b.title AS batch_title, b.batch_code,
                       c.title AS course_title, c.code AS course_code
                FROM enrollments e
                INNER JOIN students s ON s.id = e.student_id
                INNER JOIN batches b ON b.id = e.batch_id
                INNER JOIN courses c ON c.id = b.course_id
                WHERE 1=1';

        $params = [];

        if ($status !== null && $status !== '') {
            $sql .= ' AND e.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY e.enrolled_at DESC, e.id DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT e.*,
                    s.student_code, s.first_name, s.last_name,
                    b.title AS batch_title, b.batch_code, b.course_id
             FROM enrollments e
             INNER JOIN students s ON s.id = e.student_id
             INNER JOIN batches b ON b.id = e.batch_id
             WHERE e.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $enrollment = $stmt->fetch();

        return $enrollment ?: null;
    }

    public static function statusCounts(): array
    {
        $db = Database::connect();

        $rows = $db->query(
            'SELECT status, COUNT(*) AS total FROM enrollments GROUP BY status'
        )->fetchAll();

        $counts = ['enrolled' => 0, 'completed' => 0, 'dropped' => 0];

        foreach ($rows as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        $counts['all'] = array_sum($counts);

        return $counts;
    }

    public static function activeExists(int $studentId, int $batchId, ?int $exceptId = null): bool
    {
        $db = Database::connect();

        $sql = 'SELECT id FROM enrollments
                WHERE student_id = :student_id AND batch_id = :batch_id
                  AND status IN ("enrolled", "completed")';
        $params = [
            ':student_id' => $studentId,
            ':batch_id'   => $batchId,
        ];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function batchEnrollmentCount(int $batchId): int
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT COUNT(*) FROM enrollments WHERE batch_id = :batch_id AND status = "enrolled"'
        );
        $stmt->execute([':batch_id' => $batchId]);

        return (int) $stmt->fetchColumn();
    }

    public static function batchHasCapacity(int $batchId): bool
    {
        $batch = Batch::find($batchId);

        if ($batch === null) {
            return false;
        }

        if ($batch['capacity'] === null) {
            return true;
        }

        return self::batchEnrollmentCount($batchId) < (int) $batch['capacity'];
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO enrollments (student_id, batch_id, enrolled_at, status, final_grade)
             VALUES (:student_id, :batch_id, :enrolled_at, :status, :final_grade)'
        );

        return $stmt->execute([
            ':student_id'  => $data['student_id'],
            ':batch_id'    => $data['batch_id'],
            ':enrolled_at' => $data['enrolled_at'],
            ':status'      => $data['status'],
            ':final_grade' => $data['final_grade'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE enrollments SET
                student_id = :student_id,
                batch_id = :batch_id,
                status = :status,
                final_grade = :final_grade
             WHERE id = :id'
        );

        return $stmt->execute([
            ':student_id'  => $data['student_id'],
            ':batch_id'    => $data['batch_id'],
            ':status'      => $data['status'],
            ':final_grade' => $data['final_grade'],
            ':id'          => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM enrollments WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    public static function studentDisplayName(array $row): string
    {
        $name = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));

        if ($name !== '') {
            return $name;
        }

        return $row['student_code'] ?? 'Student';
    }

    public static function allForSelect(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT e.id, e.student_id,
                    s.student_code, s.first_name, s.last_name,
                    b.title AS batch_title, b.batch_code
             FROM enrollments e
             INNER JOIN students s ON s.id = e.student_id
             INNER JOIN batches b ON b.id = e.batch_id
             ORDER BY e.enrolled_at DESC, e.id DESC'
        )->fetchAll();
    }

    public static function forStudent(int $studentId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT e.id, b.title AS batch_title, b.batch_code, e.status
             FROM enrollments e
             INNER JOIN batches b ON b.id = e.batch_id
             WHERE e.student_id = :student_id
             ORDER BY e.enrolled_at DESC'
        );
        $stmt->execute([':student_id' => $studentId]);

        return $stmt->fetchAll();
    }
}
