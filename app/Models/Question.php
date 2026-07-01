<?php

class Question
{
    public static function allAdmin(?string $type = null): array
    {
        $db = Database::connect();

        $sql = 'SELECT q.*, cc.name AS category_name,
                       (SELECT COUNT(*) FROM exam_questions eq WHERE eq.question_id = q.id) AS exam_usage
                FROM question_bank q
                LEFT JOIN course_categories cc ON cc.id = q.category_id
                WHERE 1=1';
        $params = [];

        if ($type !== null && $type !== '') {
            $sql .= ' AND q.question_type = :type';
            $params[':type'] = $type;
        }

        $sql .= ' ORDER BY q.created_at DESC, q.id DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function allForSelect(): array
    {
        $db = Database::connect();

        return $db->query(
            'SELECT id, question_text, question_type, marks, subject
             FROM question_bank
             ORDER BY id DESC'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT * FROM question_bank WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        $question = $stmt->fetch();

        return $question ?: null;
    }

    public static function findWithOptions(int $id): ?array
    {
        $question = self::find($id);

        if ($question === null) {
            return null;
        }

        $question['options'] = QuestionOption::forQuestion($id);

        return $question;
    }

    public static function isInUse(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('SELECT COUNT(*) FROM exam_questions WHERE question_id = :id');
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public static function create(array $data, array $options = []): bool
    {
        $db = Database::connect();

        $db->beginTransaction();

        try {
            $stmt = $db->prepare(
                'INSERT INTO question_bank
                    (category_id, subject, question_text, question_type, difficulty, marks, created_by)
                 VALUES
                    (:category_id, :subject, :question_text, :question_type, :difficulty, :marks, :created_by)'
            );
            $stmt->execute([
                ':category_id'   => $data['category_id'],
                ':subject'       => $data['subject'],
                ':question_text' => $data['question_text'],
                ':question_type' => $data['question_type'],
                ':difficulty'    => $data['difficulty'],
                ':marks'         => $data['marks'],
                ':created_by'    => $data['created_by'],
            ]);

            $questionId = (int) $db->lastInsertId();
            QuestionOption::syncForQuestion($questionId, $options);

            $db->commit();

            return true;
        } catch (Throwable $e) {
            $db->rollBack();

            return false;
        }
    }

    public static function update(int $id, array $data, array $options = []): bool
    {
        $db = Database::connect();

        $db->beginTransaction();

        try {
            $stmt = $db->prepare(
                'UPDATE question_bank SET
                    category_id = :category_id,
                    subject = :subject,
                    question_text = :question_text,
                    question_type = :question_type,
                    difficulty = :difficulty,
                    marks = :marks
                 WHERE id = :id'
            );
            $stmt->execute([
                ':category_id'   => $data['category_id'],
                ':subject'       => $data['subject'],
                ':question_text' => $data['question_text'],
                ':question_type' => $data['question_type'],
                ':difficulty'    => $data['difficulty'],
                ':marks'         => $data['marks'],
                ':id'            => $id,
            ]);

            QuestionOption::syncForQuestion($id, $options);

            $db->commit();

            return true;
        } catch (Throwable $e) {
            $db->rollBack();

            return false;
        }
    }

    public static function delete(int $id): bool
    {
        $db = Database::connect();

        $db->beginTransaction();

        try {
            QuestionOption::deleteForQuestion($id);
            $stmt = $db->prepare('DELETE FROM question_bank WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $db->commit();

            return true;
        } catch (Throwable $e) {
            $db->rollBack();

            return false;
        }
    }

    public static function typeLabel(string $type): string
    {
        return match ($type) {
            'mcq'          => 'MCQ',
            'true_false'   => 'True / False',
            'short_answer' => 'Short Answer',
            'image'        => 'Image',
            'file'         => 'File',
            default        => ucfirst($type),
        };
    }
}
