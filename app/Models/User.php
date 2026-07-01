<?php

class User
{
    public static function findByUsername(string $username): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT u.*, r.name AS role_name
             FROM users u
             LEFT JOIN roles r ON r.id = u.role_id
             WHERE u.username = :username
             LIMIT 1'
        );
        $stmt->execute([':username' => $username]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function updateLastLogin(int $id): void
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE users SET last_login_at = :last_login_at WHERE id = :id'
        );
        $stmt->execute([
            ':last_login_at' => date('Y-m-d H:i:s'),
            ':id'            => $id,
        ]);
    }

    public static function all(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT u.id, u.username, u.email, u.first_name, u.last_name, u.phone,
                    u.status, u.last_login_at, u.created_at,
                    r.name AS role_name, b.name AS branch_name
             FROM users u
             LEFT JOIN roles r ON r.id = u.role_id
             LEFT JOIN branches b ON b.id = u.branch_id
             ORDER BY u.id ASC'
        )->fetchAll();
    }

    public static function usernameExists(string $username, ?int $exceptId = null): bool
    {
        $db = Database::connect();

        $sql = 'SELECT id FROM users WHERE username = :username';
        $params = [':username' => $username];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO users
                (role_id, branch_id, username, email, password_hash, first_name, last_name, phone, status)
             VALUES
                (:role_id, :branch_id, :username, :email, :password_hash, :first_name, :last_name, :phone, :status)'
        );

        return $stmt->execute([
            ':role_id'       => $data['role_id'],
            ':branch_id'     => $data['branch_id'],
            ':username'      => $data['username'],
            ':email'         => $data['email'],
            ':password_hash' => $data['password_hash'],
            ':first_name'    => $data['first_name'],
            ':last_name'     => $data['last_name'],
            ':phone'         => $data['phone'],
            ':status'        => $data['status'],
        ]);
    }
}
