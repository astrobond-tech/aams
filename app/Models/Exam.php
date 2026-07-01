<?php

class Exam
{
    public static function allAdmin(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT e.*,
                    c.title AS course_title, c.code AS course_code,
                    b.title AS batch_title, b.batch_code,
                    (SELECT COUNT(*) FROM exam_questions eq WHERE eq.exam_id = e.id AND eq.question_id IS NOT NULL) AS question_count,
                    (SELECT COALESCE(SUM(eq.marks), 0) FROM exam_questions eq WHERE eq.exam_id = e.id) AS assigned_marks
             FROM exams e
             LEFT JOIN courses c ON c.id = e.course_id
             LEFT JOIN batches b ON b.id = e.batch_id
             ORDER BY e.start_time DESC, e.id DESC'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT e.*, c.title AS course_title, b.title AS batch_title
             FROM exams e
             LEFT JOIN courses c ON c.id = e.course_id
             LEFT JOIN batches b ON b.id = e.batch_id
             WHERE e.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $exam = $stmt->fetch();

        return $exam ?: null;
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO exams
                (title, course_id, batch_id, exam_type, start_time, end_time,
                 duration_minutes, total_marks, passing_mark, settings, created_by)
             VALUES
                (:title, :course_id, :batch_id, :exam_type, :start_time, :end_time,
                 :duration_minutes, :total_marks, :passing_mark, :settings, :created_by)'
        );

        return $stmt->execute([
            ':title'            => $data['title'],
            ':course_id'        => $data['course_id'],
            ':batch_id'         => $data['batch_id'],
            ':exam_type'        => $data['exam_type'],
            ':start_time'       => $data['start_time'],
            ':end_time'         => $data['end_time'],
            ':duration_minutes' => $data['duration_minutes'],
            ':total_marks'      => $data['total_marks'],
            ':passing_mark'     => $data['passing_mark'],
            ':settings'         => $data['settings'],
            ':created_by'       => $data['created_by'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE exams SET
                title = :title,
                course_id = :course_id,
                batch_id = :batch_id,
                exam_type = :exam_type,
                start_time = :start_time,
                end_time = :end_time,
                duration_minutes = :duration_minutes,
                total_marks = :total_marks,
                passing_mark = :passing_mark,
                settings = :settings
             WHERE id = :id'
        );

        return $stmt->execute([
            ':title'            => $data['title'],
            ':course_id'        => $data['course_id'],
            ':batch_id'         => $data['batch_id'],
            ':exam_type'        => $data['exam_type'],
            ':start_time'       => $data['start_time'],
            ':end_time'         => $data['end_time'],
            ':duration_minutes' => $data['duration_minutes'],
            ':total_marks'      => $data['total_marks'],
            ':passing_mark'     => $data['passing_mark'],
            ':settings'         => $data['settings'],
            ':id'               => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $db->beginTransaction();

        try {
            $stmt = $db->prepare('DELETE FROM exam_questions WHERE exam_id = :id');
            $stmt->execute([':id' => $id]);

            $stmt = $db->prepare('DELETE FROM exams WHERE id = :id');
            $stmt->execute([':id' => $id]);

            $db->commit();

            return true;
        } catch (Throwable $e) {
            $db->rollBack();

            return false;
        }
    }

    public static function settingsToText(?string $json): string
    {
        if ($json === null || $json === '') {
            return '';
        }

        $data = json_decode($json, true);

        if (!is_array($data)) {
            return $json;
        }

        return (string) ($data['instructions'] ?? '');
    }

    public static function textToSettings(?string $text): ?string
    {
        if ($text === null || trim($text) === '') {
            return null;
        }

        return json_encode(['instructions' => trim($text)]);
    }

    public static function typeLabel(string $type): string
    {
        return match ($type) {
            'model_test' => 'Model Test',
            'scheduled'  => 'Scheduled',
            'practical'  => 'Practical',
            'live'       => 'Live',
            default      => ucfirst($type),
        };
    }
}
