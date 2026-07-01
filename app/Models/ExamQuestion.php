<?php

class ExamQuestion
{
    public static function forExam(int $examId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT eq.*, q.question_text, q.question_type, q.difficulty, q.subject
             FROM exam_questions eq
             INNER JOIN question_bank q ON q.id = eq.question_id
             WHERE eq.exam_id = :exam_id AND eq.question_id IS NOT NULL
             ORDER BY eq.order_index ASC, eq.id ASC'
        );
        $stmt->execute([':exam_id' => $examId]);

        return $stmt->fetchAll();
    }

    public static function existsOnExam(int $examId, int $questionId): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT id FROM exam_questions WHERE exam_id = :exam_id AND question_id = :question_id LIMIT 1'
        );
        $stmt->execute([':exam_id' => $examId, ':question_id' => $questionId]);

        return (bool) $stmt->fetch();
    }

    public static function add(int $examId, int $questionId, ?float $marks, ?int $orderIndex): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'INSERT INTO exam_questions (exam_id, question_id, marks, order_index, pool_count)
             VALUES (:exam_id, :question_id, :marks, :order_index, 0)'
        );

        return $stmt->execute([
            ':exam_id'     => $examId,
            ':question_id' => $questionId,
            ':marks'       => $marks,
            ':order_index' => $orderIndex,
        ]);
    }

    public static function remove(int $id): bool
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM exam_questions WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    public static function totalMarks(int $examId): float
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT COALESCE(SUM(marks), 0) FROM exam_questions WHERE exam_id = :exam_id'
        );
        $stmt->execute([':exam_id' => $examId]);

        return (float) $stmt->fetchColumn();
    }
}
