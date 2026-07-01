<?php

class AdmissionApplication
{
    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO admission_applications
                (student_name, email, phone, course_id, preferred_branch_id, status, submitted_at, documents)
             VALUES
                (:student_name, :email, :phone, :course_id, :preferred_branch_id, :status, :submitted_at, :documents)'
        );

        return $stmt->execute([
            ':student_name'        => $data['student_name'],
            ':email'               => $data['email'] ?: null,
            ':phone'               => $data['phone'] ?: null,
            ':course_id'           => $data['course_id'] ?: null,
            ':preferred_branch_id' => $data['preferred_branch_id'] ?: null,
            ':status'              => 'pending',
            ':submitted_at'        => date('Y-m-d H:i:s'),
            ':documents'           => $data['documents'] ?? null,
        ]);
    }

    public static function allAdmin(?string $status = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT a.*,
                       c.title AS course_title, c.code AS course_code,
                       b.name AS branch_name,
                       s.student_code AS assigned_student_code
                FROM admission_applications a
                LEFT JOIN courses c ON c.id = a.course_id
                LEFT JOIN branches b ON b.id = a.preferred_branch_id
                LEFT JOIN students s ON s.id = a.assigned_student_id
                WHERE 1=1';

        $params = [];

        if ($status !== null && $status !== '') {
            $sql .= ' AND a.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY a.submitted_at DESC, a.id DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT a.*,
                    c.title AS course_title, c.code AS course_code,
                    b.name AS branch_name,
                    s.student_code AS assigned_student_code,
                    s.first_name AS assigned_first_name,
                    s.last_name AS assigned_last_name
             FROM admission_applications a
             LEFT JOIN courses c ON c.id = a.course_id
             LEFT JOIN branches b ON b.id = a.preferred_branch_id
             LEFT JOIN students s ON s.id = a.assigned_student_id
             WHERE a.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $application = $stmt->fetch();

        return $application ?: null;
    }

    public static function statusCounts(): array
    {
        $db = Database::connect();

        $rows = $db->query(
            'SELECT status, COUNT(*) AS total FROM admission_applications GROUP BY status'
        )->fetchAll();

        $counts = ['pending' => 0, 'accepted' => 0, 'rejected' => 0];

        foreach ($rows as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        $counts['all'] = array_sum($counts);

        return $counts;
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE admission_applications SET status = :status WHERE id = :id'
        );

        return $stmt->execute([
            ':status' => $status,
            ':id'     => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM admission_applications WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }
}
