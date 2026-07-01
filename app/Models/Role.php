<?php

class Role
{
    public static function all(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT id, name FROM roles ORDER BY name ASC'
        )->fetchAll();
    }

    public static function allWithStats(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT r.id, r.name, r.description, r.created_at, r.updated_at,
                    COUNT(u.id) AS user_count
             FROM roles r
             LEFT JOIN users u ON u.role_id = r.id
             GROUP BY r.id, r.name, r.description, r.created_at, r.updated_at
             ORDER BY r.name ASC'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT * FROM roles WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $role = $stmt->fetch();

        return $role ?: null;
    }

    public static function nameExists(string $name, ?int $exceptId = null): bool
    {
        $db = Database::connect();

        $sql = 'SELECT id FROM roles WHERE name = :name';
        $params = [':name' => $name];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function userCount(int $id): int
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT COUNT(*) FROM users WHERE role_id = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn();
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO roles (name, description) VALUES (:name, :description)'
        );

        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE roles SET name = :name, description = :description WHERE id = :id'
        );

        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':id'          => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM roles WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }
}
