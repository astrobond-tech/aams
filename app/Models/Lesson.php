<?php

class Lesson
{
    public static function allAdmin(?int $courseId = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT l.*,
                       c.title AS course_title, c.code AS course_code,
                       (SELECT COUNT(*) FROM materials m WHERE m.lesson_id = l.id) AS material_count
                FROM lessons l
                INNER JOIN courses c ON c.id = l.course_id';

        $params = [];

        if ($courseId !== null && $courseId > 0) {
            $sql .= ' WHERE l.course_id = :course_id';
            $params[':course_id'] = $courseId;
        }

        $sql .= ' ORDER BY l.course_id ASC, l.order_index ASC, l.id ASC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function forCourseSelect(int $courseId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT id, title, order_index FROM lessons WHERE course_id = :course_id ORDER BY order_index ASC, id ASC'
        );
        $stmt->execute([':course_id' => $courseId]);

        return $stmt->fetchAll();
    }

    public static function forPublicCourse(int $courseId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT l.*,
                    (SELECT COUNT(*) FROM materials m WHERE m.lesson_id = l.id) AS material_count
             FROM lessons l
             WHERE l.course_id = :course_id
             ORDER BY l.order_index ASC, l.id ASC'
        );
        $stmt->execute([':course_id' => $courseId]);

        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT l.*, c.title AS course_title, c.code AS course_code
             FROM lessons l
             INNER JOIN courses c ON c.id = l.course_id
             WHERE l.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $lesson = $stmt->fetch();

        return $lesson ?: null;
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO lessons (course_id, title, description, order_index)
             VALUES (:course_id, :title, :description, :order_index)'
        );

        return $stmt->execute([
            ':course_id'   => $data['course_id'],
            ':title'       => $data['title'],
            ':description' => $data['description'],
            ':order_index' => $data['order_index'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE lessons SET
                course_id = :course_id,
                title = :title,
                description = :description,
                order_index = :order_index
             WHERE id = :id'
        );

        return $stmt->execute([
            ':course_id'   => $data['course_id'],
            ':title'       => $data['title'],
            ':description' => $data['description'],
            ':order_index' => $data['order_index'],
            ':id'          => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $db->beginTransaction();

        try {
            $stmt = $db->prepare('DELETE FROM materials WHERE lesson_id = :id');
            $stmt->execute([':id' => $id]);

            $stmt = $db->prepare('DELETE FROM lessons WHERE id = :id');
            $stmt->execute([':id' => $id]);

            $db->commit();

            return true;
        } catch (Throwable $e) {
            $db->rollBack();

            return false;
        }
    }
}
