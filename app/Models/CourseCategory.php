<?php

class CourseCategory
{
    public static function all(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT id, name FROM course_categories ORDER BY name ASC'
        )->fetchAll();
    }

    public static function allWithStats(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT c.id, c.name, c.parent_id, c.created_at, c.updated_at,
                    p.name AS parent_name,
                    COUNT(co.id) AS course_count,
                    (SELECT COUNT(*) FROM course_categories ch WHERE ch.parent_id = c.id) AS child_count
             FROM course_categories c
             LEFT JOIN course_categories p ON p.id = c.parent_id
             LEFT JOIN courses co ON co.category_id = c.id
             GROUP BY c.id, c.name, c.parent_id, c.created_at, c.updated_at, p.name
             ORDER BY c.name ASC'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT * FROM course_categories WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $category = $stmt->fetch();

        return $category ?: null;
    }

    public static function allExcept(?int $exceptId = null): array
    {
        $db = Database::connect();

        if ($exceptId === null) {
            return self::all();
        }

        $stmt = $db->prepare(
            'SELECT id, name FROM course_categories WHERE id != :id ORDER BY name ASC'
        );
        $stmt->execute([':id' => $exceptId]);

        return $stmt->fetchAll();
    }

    public static function nameExists(string $name, ?int $exceptId = null): bool
    {
        $db = Database::connect();

        $sql = 'SELECT id FROM course_categories WHERE name = :name';
        $params = [':name' => $name];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function courseCount(int $id): int
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT COUNT(*) FROM courses WHERE category_id = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn();
    }

    public static function childCount(int $id): int
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT COUNT(*) FROM course_categories WHERE parent_id = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn();
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO course_categories (name, parent_id) VALUES (:name, :parent_id)'
        );

        return $stmt->execute([
            ':name'      => $data['name'],
            ':parent_id' => $data['parent_id'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE course_categories SET name = :name, parent_id = :parent_id WHERE id = :id'
        );

        return $stmt->execute([
            ':name'      => $data['name'],
            ':parent_id' => $data['parent_id'],
            ':id'        => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM course_categories WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }
}
