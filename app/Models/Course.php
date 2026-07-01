<?php

class Course
{
    public static function published(int $limit = 0): array
    {
        $db = Database::connect();

        $sql = 'SELECT c.*, cc.name AS category_name
                FROM courses c
                LEFT JOIN course_categories cc ON cc.id = c.category_id
                WHERE c.published = 1
                ORDER BY c.created_at DESC';

        if ($limit > 0) {
            $sql .= ' LIMIT ' . $limit;
        }

        return $db->query($sql)->fetchAll();
    }

    public static function findPublished(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT c.*, cc.name AS category_name
             FROM courses c
             LEFT JOIN course_categories cc ON cc.id = c.category_id
             WHERE c.id = :id AND c.published = 1
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);

        $course = $stmt->fetch();

        return $course ?: null;
    }

    public static function allForSelect(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT id, title, code FROM courses WHERE published = 1 ORDER BY title ASC'
        )->fetchAll();
    }

    public static function allForBatchSelect(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT id, title, code FROM courses ORDER BY title ASC'
        )->fetchAll();
    }

    public static function allAdmin(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT c.*, cc.name AS category_name,
                    u.username AS created_by_name
             FROM courses c
             LEFT JOIN course_categories cc ON cc.id = c.category_id
             LEFT JOIN users u ON u.id = c.created_by
             ORDER BY c.created_at DESC'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT * FROM courses WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $course = $stmt->fetch();

        return $course ?: null;
    }

    public static function codeExists(string $code, ?int $exceptId = null): bool
    {
        $db = Database::connect();

        $sql = 'SELECT id FROM courses WHERE code = :code';
        $params = [':code' => $code];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params[':id'] = $exceptId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function batchCount(int $id): int
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT COUNT(*) FROM batches WHERE course_id = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn();
    }

    public static function create(array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO courses
                (category_id, title, code, image_path, short_description, full_description,
                 duration_hours, price, discount, offer, scholarship, published, created_by)
             VALUES
                (:category_id, :title, :code, :image_path, :short_description, :full_description,
                 :duration_hours, :price, :discount, :offer, :scholarship, :published, :created_by)'
        );

        return $stmt->execute([
            ':category_id'       => $data['category_id'],
            ':title'             => $data['title'],
            ':code'              => $data['code'],
            ':image_path'        => $data['image_path'],
            ':short_description' => $data['short_description'],
            ':full_description'  => $data['full_description'],
            ':duration_hours'    => $data['duration_hours'],
            ':price'             => $data['price'],
            ':discount'          => $data['discount'],
            ':offer'             => $data['offer'],
            ':scholarship'       => $data['scholarship'],
            ':published'         => $data['published'],
            ':created_by'        => $data['created_by'],
        ]);
    }

    public static function update(int $id, array $data): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'UPDATE courses SET
                category_id = :category_id,
                title = :title,
                code = :code,
                image_path = :image_path,
                short_description = :short_description,
                full_description = :full_description,
                duration_hours = :duration_hours,
                price = :price,
                discount = :discount,
                offer = :offer,
                scholarship = :scholarship,
                published = :published
             WHERE id = :id'
        );

        return $stmt->execute([
            ':category_id'       => $data['category_id'],
            ':title'             => $data['title'],
            ':code'              => $data['code'],
            ':image_path'        => $data['image_path'],
            ':short_description' => $data['short_description'],
            ':full_description'  => $data['full_description'],
            ':duration_hours'    => $data['duration_hours'],
            ':price'             => $data['price'],
            ':discount'          => $data['discount'],
            ':offer'             => $data['offer'],
            ':scholarship'       => $data['scholarship'],
            ':published'         => $data['published'],
            ':id'                => $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM courses WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    public static function discountedPrice(array $course): float
    {
        $price = (float) ($course['price'] ?? 0);
        $discount = (float) ($course['discount'] ?? 0);

        if ($discount <= 0) {
            return $price;
        }

        return max(0, round($price * (1 - min(100, $discount) / 100), 2));
    }

    public static function hasPromotion(array $course): bool
    {
        return (float) ($course['discount'] ?? 0) > 0
            || trim((string) ($course['offer'] ?? '')) !== ''
            || (float) ($course['scholarship'] ?? 0) > 0;
    }

    public static function slideImageUrl(array $course): string
    {
        if (empty($course['image_path'])) {
            return '';
        }

        return asset_url($course['image_path']);
    }
}
