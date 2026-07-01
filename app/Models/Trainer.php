<?php

class Trainer
{
    public static function allAdmin(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT t.*,
                    u.username, u.first_name, u.last_name, u.email, u.phone,
                    (SELECT COUNT(*) FROM batches b WHERE b.trainer_id = t.id) AS batch_count
             FROM trainers t
             LEFT JOIN users u ON u.id = t.user_id
             ORDER BY t.created_at DESC'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT t.*, u.username, u.first_name, u.last_name, u.email, u.phone
             FROM trainers t
             LEFT JOIN users u ON u.id = t.user_id
             WHERE t.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $trainer = $stmt->fetch();

        return $trainer ?: null;
    }

    public static function availableUsers(?int $exceptTrainerId = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT u.id, u.username, u.first_name, u.last_name
                FROM users u
                WHERE u.status = "active"
                  AND u.id NOT IN (
                      SELECT user_id FROM trainers
                      WHERE user_id IS NOT NULL';

        if ($exceptTrainerId !== null) {
            $sql .= ' AND id != :trainer_id';
        }

        $sql .= ') ORDER BY u.username ASC';

        $stmt = $db->prepare($sql);
        $params = [];

        if ($exceptTrainerId !== null) {
            $params[':trainer_id'] = $exceptTrainerId;
        }

        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function userIdTaken(int $userId, ?int $exceptTrainerId = null): bool
    {
        if ($userId <= 0) {
            return false;
        }

        $db = Database::connect();

        $sql = 'SELECT id FROM trainers WHERE user_id = :user_id';
        $params = [':user_id' => $userId];

        if ($exceptTrainerId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptTrainerId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function batchCount(int $id): int
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT COUNT(*) FROM batches WHERE trainer_id = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn();
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO trainers (user_id, photo_path, bio, specialties, hired_at)
             VALUES (:user_id, :photo_path, :bio, :specialties, :hired_at)'
        );

        return $stmt->execute([
            ':user_id'     => $data['user_id'],
            ':photo_path'  => $data['photo_path'],
            ':bio'         => $data['bio'],
            ':specialties' => $data['specialties'],
            ':hired_at'    => $data['hired_at'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE trainers SET
                user_id = :user_id,
                photo_path = :photo_path,
                bio = :bio,
                specialties = :specialties,
                hired_at = :hired_at
             WHERE id = :id'
        );

        return $stmt->execute([
            ':user_id'     => $data['user_id'],
            ':photo_path'  => $data['photo_path'],
            ':bio'         => $data['bio'],
            ':specialties' => $data['specialties'],
            ':hired_at'    => $data['hired_at'],
            ':id'          => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM trainers WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    public static function displayName(array $trainer): string
    {
        $name = trim(($trainer['first_name'] ?? '') . ' ' . ($trainer['last_name'] ?? ''));

        if ($name !== '') {
            return $name;
        }

        if (!empty($trainer['username'])) {
            return $trainer['username'];
        }

        return 'Trainer #' . ($trainer['id'] ?? '');
    }

    public static function initials(array $trainer): string
    {
        $first = trim($trainer['first_name'] ?? '');
        $last = trim($trainer['last_name'] ?? '');

        if ($first !== '' || $last !== '') {
            return strtoupper(mb_substr($first, 0, 1) . mb_substr($last, 0, 1));
        }

        $username = trim($trainer['username'] ?? '');

        if ($username !== '') {
            return strtoupper(mb_substr($username, 0, 2));
        }

        return 'TR';
    }

    public static function photoUrl(array $trainer): string
    {
        if (empty($trainer['photo_path'])) {
            return '';
        }

        return asset_url($trainer['photo_path']);
    }

    public static function forHomepage(?int $limit = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT t.*,
                       u.username, u.first_name, u.last_name, u.email, u.phone,
                       (SELECT COUNT(*) FROM batches b WHERE b.trainer_id = t.id) AS batch_count
                FROM trainers t
                LEFT JOIN users u ON u.id = t.user_id
                ORDER BY batch_count DESC, u.first_name ASC, u.last_name ASC, t.id ASC';

        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        return $db->query($sql)->fetchAll();
    }

    public static function allForSelect(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT t.id, t.user_id, u.username, u.first_name, u.last_name
             FROM trainers t
             LEFT JOIN users u ON u.id = t.user_id
             ORDER BY u.username ASC, t.id ASC'
        )->fetchAll();
    }
}
