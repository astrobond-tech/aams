<?php

class QuestionOption
{
    public static function forQuestion(int $questionId): array
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            'SELECT * FROM question_options WHERE question_id = :question_id ORDER BY option_order ASC, id ASC'
        );
        $stmt->execute([':question_id' => $questionId]);

        return $stmt->fetchAll();
    }

    public static function syncForQuestion(int $questionId, array $options): void
    {
        self::deleteForQuestion($questionId);

        if (empty($options)) {
            return;
        }

        $db = Database::connect();
        $stmt = $db->prepare(
            'INSERT INTO question_options (question_id, option_text, is_correct, option_order)
             VALUES (:question_id, :option_text, :is_correct, :option_order)'
        );

        $order = 1;
        foreach ($options as $option) {
            if (trim($option['option_text'] ?? '') === '') {
                continue;
            }
            $stmt->execute([
                ':question_id'  => $questionId,
                ':option_text'  => $option['option_text'],
                ':is_correct'   => !empty($option['is_correct']) ? 1 : 0,
                ':option_order' => $order++,
            ]);
        }
    }

    public static function deleteForQuestion(int $questionId): void
    {
        $db = Database::connect();

        $stmt = $db->prepare('DELETE FROM question_options WHERE question_id = :question_id');
        $stmt->execute([':question_id' => $questionId]);
    }
}
