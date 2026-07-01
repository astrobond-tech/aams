<?php

class Material
{
    public static function allAdmin(?int $courseId = null, ?int $lessonId = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT m.*,
                       c.title AS course_title, c.code AS course_code,
                       l.title AS lesson_title
                FROM materials m
                INNER JOIN courses c ON c.id = m.course_id
                LEFT JOIN lessons l ON l.id = m.lesson_id
                WHERE 1=1';

        $params = [];

        if ($courseId !== null && $courseId > 0) {
            $sql .= ' AND m.course_id = :course_id';
            $params[':course_id'] = $courseId;
        }

        if ($lessonId !== null && $lessonId > 0) {
            $sql .= ' AND m.lesson_id = :lesson_id';
            $params[':lesson_id'] = $lessonId;
        }

        $sql .= ' ORDER BY m.course_id ASC, m.lesson_id ASC, m.id ASC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function forLesson(int $lessonId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT * FROM materials WHERE lesson_id = :lesson_id ORDER BY id ASC'
        );
        $stmt->execute([':lesson_id' => $lessonId]);

        return $stmt->fetchAll();
    }

    public static function courseLevel(int $courseId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT * FROM materials
             WHERE course_id = :course_id AND lesson_id IS NULL
             ORDER BY id ASC'
        );
        $stmt->execute([':course_id' => $courseId]);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT m.*, c.title AS course_title, l.title AS lesson_title
             FROM materials m
             INNER JOIN courses c ON c.id = m.course_id
             LEFT JOIN lessons l ON l.id = m.lesson_id
             WHERE m.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $material = $stmt->fetch();

        return $material ?: null;
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO materials
                (lesson_id, course_id, title, type, file_path, url, duration)
             VALUES
                (:lesson_id, :course_id, :title, :type, :file_path, :url, :duration)'
        );

        return $stmt->execute([
            ':lesson_id'  => $data['lesson_id'],
            ':course_id'  => $data['course_id'],
            ':title'      => $data['title'],
            ':type'       => $data['type'],
            ':file_path'  => $data['file_path'],
            ':url'        => $data['url'],
            ':duration'   => $data['duration'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE materials SET
                lesson_id = :lesson_id,
                course_id = :course_id,
                title = :title,
                type = :type,
                file_path = :file_path,
                url = :url,
                duration = :duration
             WHERE id = :id'
        );

        return $stmt->execute([
            ':lesson_id'  => $data['lesson_id'],
            ':course_id'  => $data['course_id'],
            ':title'      => $data['title'],
            ':type'       => $data['type'],
            ':file_path'  => $data['file_path'],
            ':url'        => $data['url'],
            ':duration'   => $data['duration'],
            ':id'         => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM materials WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    public static function typeLabel(string $type): string
    {
        return match ($type) {
            'video'    => 'Video',
            'pdf'      => 'PDF',
            'ppt'      => 'PPT',
            'document' => 'Document',
            'quiz'     => 'Quiz',
            'other'    => 'Other',
            default    => ucfirst($type),
        };
    }

    public static function types(): array
    {
        return ['video', 'pdf', 'ppt', 'document', 'quiz', 'other'];
    }
}
