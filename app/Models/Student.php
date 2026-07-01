<?php

class Student
{
    public static function allAdmin(?string $status = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT s.*,
                       b.name AS branch_name,
                       u.username AS linked_username,
                       (SELECT COUNT(*) FROM enrollments e WHERE e.student_id = s.id) AS enrollment_count
                FROM students s
                LEFT JOIN branches b ON b.id = s.branch_id
                LEFT JOIN users u ON u.id = s.user_id
                WHERE 1=1';

        $params = [];

        if ($status !== null && $status !== '') {
            $sql .= ' AND s.current_status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY s.created_at DESC, s.id DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT s.*, b.name AS branch_name, u.username AS linked_username
             FROM students s
             LEFT JOIN branches b ON b.id = s.branch_id
             LEFT JOIN users u ON u.id = s.user_id
             WHERE s.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $student = $stmt->fetch();

        return $student ?: null;
    }

    public static function statusCounts(): array
    {
        $db = Database::connect();

        $rows = $db->query(
            'SELECT current_status, COUNT(*) AS total FROM students GROUP BY current_status'
        )->fetchAll();

        $counts = ['active' => 0, 'completed' => 0, 'dropped' => 0, 'inactive' => 0];

        foreach ($rows as $row) {
            $counts[$row['current_status']] = (int) $row['total'];
        }

        $counts['all'] = array_sum($counts);

        return $counts;
    }

    public static function studentCodeExists(string $code, ?int $exceptId = null): bool
    {
        $db = Database::connect();

        $sql = 'SELECT id FROM students WHERE student_code = :code';
        $params = [':code' => $code];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function userIdTaken(int $userId, ?int $exceptStudentId = null): bool
    {
        if ($userId <= 0) {
            return false;
        }

        $db = Database::connect();

        $sql = 'SELECT id FROM students WHERE user_id = :user_id';
        $params = [':user_id' => $userId];

        if ($exceptStudentId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptStudentId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function availableUsers(?int $exceptStudentId = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT u.id, u.username, u.first_name, u.last_name
                FROM users u
                WHERE u.status = "active"
                  AND u.id NOT IN (
                      SELECT user_id FROM students
                      WHERE user_id IS NOT NULL';

        if ($exceptStudentId !== null) {
            $sql .= ' AND id != :student_id';
        }

        $sql .= ') ORDER BY u.username ASC';

        $stmt = $db->prepare($sql);
        $params = [];

        if ($exceptStudentId !== null) {
            $params[':student_id'] = $exceptStudentId;
        }

        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function isInUse(int $id): bool
    {
        $db = Database::connect();

        $checks = [
            'SELECT COUNT(*) FROM enrollments WHERE student_id = :id',
            'SELECT COUNT(*) FROM guardians WHERE student_id = :id',
            'SELECT COUNT(*) FROM invoices WHERE student_id = :id',
            'SELECT COUNT(*) FROM payments WHERE student_id = :id',
            'SELECT COUNT(*) FROM admission_applications WHERE assigned_student_id = :id',
        ];

        foreach ($checks as $sql) {
            $stmt = $db->prepare($sql);
            $stmt->execute([':id' => $id]);
            if ((int) $stmt->fetchColumn() > 0) {
                return true;
            }
        }

        return false;
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO students
                (user_id, student_code, first_name, last_name, dob, gender,
                 phone, email, admission_date, current_status, branch_id)
             VALUES
                (:user_id, :student_code, :first_name, :last_name, :dob, :gender,
                 :phone, :email, :admission_date, :current_status, :branch_id)'
        );

        return $stmt->execute([
            ':user_id'         => $data['user_id'],
            ':student_code'    => $data['student_code'],
            ':first_name'      => $data['first_name'],
            ':last_name'       => $data['last_name'],
            ':dob'             => $data['dob'],
            ':gender'          => $data['gender'],
            ':phone'           => $data['phone'],
            ':email'           => $data['email'],
            ':admission_date'  => $data['admission_date'],
            ':current_status'  => $data['current_status'],
            ':branch_id'       => $data['branch_id'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE students SET
                user_id = :user_id,
                student_code = :student_code,
                first_name = :first_name,
                last_name = :last_name,
                dob = :dob,
                gender = :gender,
                phone = :phone,
                email = :email,
                admission_date = :admission_date,
                current_status = :current_status,
                branch_id = :branch_id
             WHERE id = :id'
        );

        return $stmt->execute([
            ':user_id'         => $data['user_id'],
            ':student_code'    => $data['student_code'],
            ':first_name'      => $data['first_name'],
            ':last_name'       => $data['last_name'],
            ':dob'             => $data['dob'],
            ':gender'          => $data['gender'],
            ':phone'           => $data['phone'],
            ':email'           => $data['email'],
            ':admission_date'  => $data['admission_date'],
            ':current_status'  => $data['current_status'],
            ':branch_id'       => $data['branch_id'],
            ':id'              => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM students WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    public static function displayName(array $student): string
    {
        $name = trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? ''));

        if ($name !== '') {
            return $name;
        }

        return $student['student_code'] ?? 'Student';
    }

    public static function findByEmail(string $email): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT * FROM students WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);

        $student = $stmt->fetch();

        return $student ?: null;
    }

    public static function allForSelect(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT id, student_code, first_name, last_name
             FROM students
             WHERE current_status = "active"
             ORDER BY student_code ASC'
        )->fetchAll();
    }
}
