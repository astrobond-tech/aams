<?php

class Batch
{
    public static function allAdmin(?string $status = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT b.*,
                       c.title AS course_title, c.code AS course_code,
                       br.name AS branch_name,
                       u.first_name AS trainer_first_name, u.last_name AS trainer_last_name,
                       u.username AS trainer_username,
                       (SELECT COUNT(*) FROM enrollments e WHERE e.batch_id = b.id) AS enrollment_count
                FROM batches b
                INNER JOIN courses c ON c.id = b.course_id
                LEFT JOIN branches br ON br.id = b.branch_id
                LEFT JOIN trainers t ON t.id = b.trainer_id
                LEFT JOIN users u ON u.id = t.user_id
                WHERE 1=1';

        $params = [];

        if ($status !== null && $status !== '') {
            $sql .= ' AND b.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY b.start_date DESC, b.id DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT * FROM batches WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $batch = $stmt->fetch();

        return $batch ?: null;
    }

    public static function batchCodeExists(string $code, ?int $exceptId = null): bool
    {
        $db = Database::connect();

        $sql = 'SELECT id FROM batches WHERE batch_code = :code';
        $params = [':code' => $code];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function statusCounts(): array
    {
        $db = Database::connect();

        $rows = $db->query(
            'SELECT status, COUNT(*) AS total FROM batches GROUP BY status'
        )->fetchAll();

        $counts = ['upcoming' => 0, 'running' => 0, 'completed' => 0, 'cancelled' => 0];

        foreach ($rows as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        $counts['all'] = array_sum($counts);

        return $counts;
    }

    public static function enrollmentCount(int $id): int
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT COUNT(*) FROM enrollments WHERE batch_id = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn();
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO batches
                (course_id, title, batch_code, trainer_id, start_date, end_date,
                 schedule, capacity, status, branch_id)
             VALUES
                (:course_id, :title, :batch_code, :trainer_id, :start_date, :end_date,
                 :schedule, :capacity, :status, :branch_id)'
        );

        return $stmt->execute([
            ':course_id'   => $data['course_id'],
            ':title'       => $data['title'],
            ':batch_code'  => $data['batch_code'],
            ':trainer_id'  => $data['trainer_id'],
            ':start_date'  => $data['start_date'],
            ':end_date'    => $data['end_date'],
            ':schedule'    => $data['schedule'],
            ':capacity'    => $data['capacity'],
            ':status'      => $data['status'],
            ':branch_id'   => $data['branch_id'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE batches SET
                course_id = :course_id,
                title = :title,
                batch_code = :batch_code,
                trainer_id = :trainer_id,
                start_date = :start_date,
                end_date = :end_date,
                schedule = :schedule,
                capacity = :capacity,
                status = :status,
                branch_id = :branch_id
             WHERE id = :id'
        );

        return $stmt->execute([
            ':course_id'   => $data['course_id'],
            ':title'       => $data['title'],
            ':batch_code'  => $data['batch_code'],
            ':trainer_id'  => $data['trainer_id'],
            ':start_date'  => $data['start_date'],
            ':end_date'    => $data['end_date'],
            ':schedule'    => $data['schedule'],
            ':capacity'    => $data['capacity'],
            ':status'      => $data['status'],
            ':branch_id'   => $data['branch_id'],
            ':id'          => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM batches WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    public static function scheduleToText(?string $json): string
    {
        if ($json === null || $json === '') {
            return '';
        }

        $data = json_decode($json, true);

        if (!is_array($data)) {
            return $json;
        }

        return (string) ($data['description'] ?? json_encode($data));
    }

    public static function textToSchedule(?string $text): ?string
    {
        if ($text === null || trim($text) === '') {
            return null;
        }

        return json_encode(['description' => trim($text)]);
    }

    public static function openForEnrollment(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT b.*,
                    c.title AS course_title, c.code AS course_code, c.price,
                    br.name AS branch_name,
                    u.first_name AS trainer_first_name, u.last_name AS trainer_last_name,
                    u.username AS trainer_username,
                    (SELECT COUNT(*) FROM enrollments e
                     WHERE e.batch_id = b.id AND e.status = "enrolled") AS enrollment_count
             FROM batches b
             INNER JOIN courses c ON c.id = b.course_id AND c.published = 1
             LEFT JOIN branches br ON br.id = b.branch_id
             LEFT JOIN trainers t ON t.id = b.trainer_id
             LEFT JOIN users u ON u.id = t.user_id
             WHERE b.status IN ("upcoming", "running")
               AND (b.capacity IS NULL OR b.capacity > (
                   SELECT COUNT(*) FROM enrollments e
                   WHERE e.batch_id = b.id AND e.status = "enrolled"
               ))
             ORDER BY b.start_date ASC, b.id ASC'
        )->fetchAll();
    }

    public static function openForCourse(int $courseId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT b.*,
                    c.title AS course_title, c.code AS course_code,
                    br.name AS branch_name,
                    u.first_name AS trainer_first_name, u.last_name AS trainer_last_name,
                    u.username AS trainer_username,
                    (SELECT COUNT(*) FROM enrollments e
                     WHERE e.batch_id = b.id AND e.status = "enrolled") AS enrollment_count
             FROM batches b
             INNER JOIN courses c ON c.id = b.course_id AND c.published = 1
             LEFT JOIN branches br ON br.id = b.branch_id
             LEFT JOIN trainers t ON t.id = b.trainer_id
             LEFT JOIN users u ON u.id = t.user_id
             WHERE b.course_id = :course_id
               AND b.status IN ("upcoming", "running")
               AND (b.capacity IS NULL OR b.capacity > (
                   SELECT COUNT(*) FROM enrollments e
                   WHERE e.batch_id = b.id AND e.status = "enrolled"
               ))
             ORDER BY b.start_date ASC, b.id ASC'
        );
        $stmt->execute([':course_id' => $courseId]);

        return $stmt->fetchAll();
    }

    public static function findPublic(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT b.*, c.title AS course_title, c.code AS course_code, c.published,
                    b.branch_id, b.course_id
             FROM batches b
             INNER JOIN courses c ON c.id = b.course_id
             WHERE b.id = :id AND b.status IN ("upcoming", "running")
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $batch = $stmt->fetch();

        return $batch ?: null;
    }

    public static function trainerDisplayName(array $batch): string
    {
        $name = trim(($batch['trainer_first_name'] ?? '') . ' ' . ($batch['trainer_last_name'] ?? ''));

        if ($name !== '') {
            return $name;
        }

        return $batch['trainer_username'] ?? '—';
    }
}
