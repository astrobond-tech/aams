<?php

class Branch
{
    public static function all(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT * FROM branches ORDER BY name ASC'
        )->fetchAll();
    }

    public static function allWithStats(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT b.*,
                    (SELECT COUNT(*) FROM users u WHERE u.branch_id = b.id) AS user_count,
                    (SELECT COUNT(*) FROM batches ba WHERE ba.branch_id = b.id) AS batch_count,
                    (SELECT COUNT(*) FROM students s WHERE s.branch_id = b.id) AS student_count
             FROM branches b
             ORDER BY b.name ASC'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT * FROM branches WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $branch = $stmt->fetch();

        return $branch ?: null;
    }

    public static function codeExists(string $code, ?int $exceptId = null): bool
    {
        $db = Database::connect();

        $sql = 'SELECT id FROM branches WHERE code = :code';
        $params = [':code' => $code];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function isInUse(int $id): bool
    {
        $db = Database::connect();

        $checks = [
            'SELECT COUNT(*) FROM users WHERE branch_id = :id',
            'SELECT COUNT(*) FROM batches WHERE branch_id = :id',
            'SELECT COUNT(*) FROM students WHERE branch_id = :id',
            'SELECT COUNT(*) FROM admission_applications WHERE preferred_branch_id = :id',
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
            'INSERT INTO branches (name, code, address, phone, email)
             VALUES (:name, :code, :address, :phone, :email)'
        );

        return $stmt->execute([
            ':name'    => $data['name'],
            ':code'    => $data['code'],
            ':address' => $data['address'],
            ':phone'   => $data['phone'],
            ':email'   => $data['email'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE branches SET
                name = :name,
                code = :code,
                address = :address,
                phone = :phone,
                email = :email
             WHERE id = :id'
        );

        return $stmt->execute([
            ':name'    => $data['name'],
            ':code'    => $data['code'],
            ':address' => $data['address'],
            ':phone'   => $data['phone'],
            ':email'   => $data['email'],
            ':id'      => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM branches WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }
}
