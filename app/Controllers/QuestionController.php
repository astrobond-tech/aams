<?php

class QuestionController
{
    public function index(): void
    {
        require_auth();

        view('questions.index', [
            'pageTitle' => 'Question Bank — ' . app_config('name'),
            'questions' => Question::allAdmin(),
            'activeNav' => 'questions',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('questions.form', [
            'pageTitle'  => 'Create Question — ' . app_config('name'),
            'question'   => null,
            'options'    => [],
            'categories' => CourseCategory::all(),
            'activeNav'  => 'questions',
            'error'      => flash('error'),
            'old'        => $_SESSION['_old_question'] ?? [],
        ]);

        unset($_SESSION['_old_question']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedQuestionInput();
        $options = $this->parsedOptions($data['question_type']);
        $_SESSION['_old_question'] = array_merge($data, ['options' => $options]);

        $error = $this->validateQuestion($data, $options);
        if ($error !== null) {
            flash('error', $error);
            redirect('/questions/create');
        }

        $data['created_by'] = auth_user()['id'] ?? null;

        if (!Question::create($this->normalizeQuestionData($data), $options)) {
            flash('error', 'Unable to create question. Please try again.');
            redirect('/questions/create');
        }

        unset($_SESSION['_old_question']);
        flash('success', 'Question created successfully.');
        redirect('/questions');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $question = Question::findWithOptions($id);

        if ($question === null) {
            flash('error', 'Question not found.');
            redirect('/questions');
        }

        view('questions.form', [
            'pageTitle'  => 'Edit Question — ' . app_config('name'),
            'question'   => $question,
            'options'    => $question['options'],
            'categories' => CourseCategory::all(),
            'activeNav'  => 'questions',
            'error'      => flash('error'),
            'old'        => $_SESSION['_old_question'] ?? [],
        ]);

        unset($_SESSION['_old_question']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $question = Question::find($id);

        if ($question === null) {
            flash('error', 'Question not found.');
            redirect('/questions');
        }

        $data = $this->validatedQuestionInput();
        $options = $this->parsedOptions($data['question_type']);
        $_SESSION['_old_question'] = array_merge($data, ['options' => $options]);

        $error = $this->validateQuestion($data, $options);
        if ($error !== null) {
            flash('error', $error);
            redirect('/questions/edit?id=' . $id);
        }

        if (!Question::update($id, $this->normalizeQuestionData($data), $options)) {
            flash('error', 'Unable to update question. Please try again.');
            redirect('/questions/edit?id=' . $id);
        }

        unset($_SESSION['_old_question']);
        flash('success', 'Question updated successfully.');
        redirect('/questions');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $question = Question::find($id);

        if ($question === null) {
            flash('error', 'Question not found.');
            redirect('/questions');
        }

        if (Question::isInUse($id)) {
            flash('error', 'Cannot delete a question assigned to an exam.');
            redirect('/questions');
        }

        if (!Question::delete($id)) {
            flash('error', 'Unable to delete question.');
            redirect('/questions');
        }

        flash('success', 'Question deleted successfully.');
        redirect('/questions');
    }

    private function validatedQuestionInput(): array
    {
        return [
            'category_id'   => (int) ($_POST['category_id'] ?? 0),
            'subject'       => trim($_POST['subject'] ?? ''),
            'question_text' => trim($_POST['question_text'] ?? ''),
            'question_type' => $_POST['question_type'] ?? 'mcq',
            'difficulty'    => $_POST['difficulty'] ?? 'medium',
            'marks'         => trim($_POST['marks'] ?? '1'),
        ];
    }

    private function parsedOptions(string $type): array
    {
        if (!in_array($type, ['mcq', 'true_false'], true)) {
            return [];
        }

        $texts = $_POST['option_text'] ?? [];
        $correct = (int) ($_POST['correct_option'] ?? -1);
        $options = [];

        if ($type === 'true_false' && empty($texts)) {
            return [
                ['option_text' => 'True', 'is_correct' => $correct === 0 ? 1 : 0],
                ['option_text' => 'False', 'is_correct' => $correct === 1 ? 1 : 0],
            ];
        }

        foreach ($texts as $index => $text) {
            $options[] = [
                'option_text' => trim($text),
                'is_correct'  => (int) $index === $correct ? 1 : 0,
            ];
        }

        return $options;
    }

    private function validateQuestion(array $data, array $options): ?string
    {
        if ($data['question_text'] === '') {
            return 'Question text is required.';
        }

        if (!in_array($data['question_type'], ['mcq', 'true_false', 'short_answer', 'image', 'file'], true)) {
            return 'Invalid question type.';
        }

        if (!in_array($data['difficulty'], ['easy', 'medium', 'hard'], true)) {
            return 'Invalid difficulty level.';
        }

        if (!is_numeric($data['marks']) || (float) $data['marks'] <= 0) {
            return 'Marks must be greater than zero.';
        }

        if (in_array($data['question_type'], ['mcq', 'true_false'], true)) {
            $validOptions = array_filter($options, fn ($o) => ($o['option_text'] ?? '') !== '');
            if (count($validOptions) < 2) {
                return 'Please provide at least two answer options.';
            }
            $hasCorrect = false;
            foreach ($validOptions as $opt) {
                if (!empty($opt['is_correct'])) {
                    $hasCorrect = true;
                    break;
                }
            }
            if (!$hasCorrect) {
                return 'Please mark one correct answer.';
            }
        }

        return null;
    }

    private function normalizeQuestionData(array $data): array
    {
        $data['category_id'] = $data['category_id'] > 0 ? $data['category_id'] : null;
        $data['subject']     = $data['subject'] !== '' ? $data['subject'] : null;
        $data['marks']       = number_format((float) $data['marks'], 2, '.', '');

        return $data;
    }
}
