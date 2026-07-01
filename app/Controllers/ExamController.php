<?php

class ExamController
{
    public function index(): void
    {
        require_auth();

        view('exams.index', [
            'pageTitle' => 'Exams — ' . app_config('name'),
            'exams'     => Exam::allAdmin(),
            'activeNav' => 'exams',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('exams.form', [
            'pageTitle' => 'Create Exam — ' . app_config('name'),
            'exam'      => null,
            'courses'   => Course::allForBatchSelect(),
            'batches'   => Batch::allAdmin(),
            'activeNav' => 'exams',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_exam'] ?? [],
        ]);

        unset($_SESSION['_old_exam']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedExamInput();
        $_SESSION['_old_exam'] = $data;

        $error = $this->validateExam($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/exams/create');
        }

        $data['created_by'] = auth_user()['id'] ?? null;

        if (!Exam::create($this->normalizeExamData($data))) {
            flash('error', 'Unable to create exam. Please try again.');
            redirect('/exams/create');
        }

        unset($_SESSION['_old_exam']);
        flash('success', 'Exam created successfully. Add questions to complete setup.');
        redirect('/exams');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $exam = Exam::find($id);

        if ($exam === null) {
            flash('error', 'Exam not found.');
            redirect('/exams');
        }

        view('exams.form', [
            'pageTitle' => 'Edit Exam — ' . app_config('name'),
            'exam'      => $exam,
            'courses'   => Course::allForBatchSelect(),
            'batches'   => Batch::allAdmin(),
            'activeNav' => 'exams',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_exam'] ?? [],
        ]);

        unset($_SESSION['_old_exam']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $exam = Exam::find($id);

        if ($exam === null) {
            flash('error', 'Exam not found.');
            redirect('/exams');
        }

        $data = $this->validatedExamInput();
        $_SESSION['_old_exam'] = $data;

        $error = $this->validateExam($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/exams/edit?id=' . $id);
        }

        if (!Exam::update($id, $this->normalizeExamData($data))) {
            flash('error', 'Unable to update exam.');
            redirect('/exams/edit?id=' . $id);
        }

        unset($_SESSION['_old_exam']);
        flash('success', 'Exam updated successfully.');
        redirect('/exams');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);

        if (Exam::find($id) === null) {
            flash('error', 'Exam not found.');
            redirect('/exams');
        }

        if (!Exam::delete($id)) {
            flash('error', 'Unable to delete exam.');
            redirect('/exams');
        }

        flash('success', 'Exam deleted successfully.');
        redirect('/exams');
    }

    public function questions(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $exam = Exam::find($id);

        if ($exam === null) {
            flash('error', 'Exam not found.');
            redirect('/exams');
        }

        view('exams.questions', [
            'pageTitle'       => 'Exam Questions — ' . app_config('name'),
            'exam'            => $exam,
            'examQuestions'   => ExamQuestion::forExam($id),
            'questionOptions' => Question::allForSelect(),
            'totalMarks'      => ExamQuestion::totalMarks($id),
            'activeNav'       => 'exams',
            'success'         => flash('success'),
            'error'           => flash('error'),
        ]);
    }

    public function addQuestion(): void
    {
        require_auth();

        $examId = (int) ($_POST['exam_id'] ?? 0);
        $questionId = (int) ($_POST['question_id'] ?? 0);
        $marks = trim($_POST['marks'] ?? '');
        $orderIndex = trim($_POST['order_index'] ?? '');

        $exam = Exam::find($examId);

        if ($exam === null) {
            flash('error', 'Exam not found.');
            redirect('/exams');
        }

        if ($questionId <= 0 || Question::find($questionId) === null) {
            flash('error', 'Please select a valid question.');
            redirect('/exams/questions?id=' . $examId);
        }

        if (ExamQuestion::existsOnExam($examId, $questionId)) {
            flash('error', 'This question is already on the exam.');
            redirect('/exams/questions?id=' . $examId);
        }

        $question = Question::find($questionId);
        $marksValue = $marks !== '' ? (float) $marks : (float) $question['marks'];

        if ($marksValue <= 0) {
            flash('error', 'Marks must be greater than zero.');
            redirect('/exams/questions?id=' . $examId);
        }

        $order = $orderIndex !== '' ? (int) $orderIndex : count(ExamQuestion::forExam($examId)) + 1;

        if (!ExamQuestion::add($examId, $questionId, $marksValue, $order)) {
            flash('error', 'Unable to add question.');
            redirect('/exams/questions?id=' . $examId);
        }

        flash('success', 'Question added to exam.');
        redirect('/exams/questions?id=' . $examId);
    }

    public function removeQuestion(): void
    {
        require_auth();

        $examId = (int) ($_POST['exam_id'] ?? 0);
        $id = (int) ($_POST['id'] ?? 0);

        if (!ExamQuestion::remove($id)) {
            flash('error', 'Unable to remove question.');
        } else {
            flash('success', 'Question removed from exam.');
        }

        redirect('/exams/questions?id=' . $examId);
    }

    private function validatedExamInput(): array
    {
        return [
            'title'             => trim($_POST['title'] ?? ''),
            'course_id'         => (int) ($_POST['course_id'] ?? 0),
            'batch_id'          => (int) ($_POST['batch_id'] ?? 0),
            'exam_type'         => $_POST['exam_type'] ?? 'scheduled',
            'start_time'        => trim($_POST['start_time'] ?? ''),
            'end_time'          => trim($_POST['end_time'] ?? ''),
            'duration_minutes'  => trim($_POST['duration_minutes'] ?? ''),
            'total_marks'       => trim($_POST['total_marks'] ?? ''),
            'passing_mark'      => trim($_POST['passing_mark'] ?? ''),
            'instructions'      => trim($_POST['instructions'] ?? ''),
        ];
    }

    private function validateExam(array $data): ?string
    {
        if ($data['title'] === '') {
            return 'Exam title is required.';
        }

        if (!in_array($data['exam_type'], ['model_test', 'scheduled', 'practical', 'live'], true)) {
            return 'Invalid exam type.';
        }

        foreach (['total_marks' => 'total marks', 'passing_mark' => 'passing mark'] as $field => $label) {
            if ($data[$field] !== '' && (!is_numeric($data[$field]) || (float) $data[$field] < 0)) {
                return 'Please enter a valid ' . $label . '.';
            }
        }

        if ($data['duration_minutes'] !== '' && (!ctype_digit($data['duration_minutes']) || (int) $data['duration_minutes'] < 1)) {
            return 'Duration must be a positive number of minutes.';
        }

        return null;
    }

    private function normalizeExamData(array $data): array
    {
        return [
            'title'            => $data['title'],
            'course_id'        => $data['course_id'] > 0 ? $data['course_id'] : null,
            'batch_id'         => $data['batch_id'] > 0 ? $data['batch_id'] : null,
            'exam_type'        => $data['exam_type'],
            'start_time'       => self::normalizeDateTime($data['start_time']),
            'end_time'         => self::normalizeDateTime($data['end_time']),
            'duration_minutes' => $data['duration_minutes'] !== '' ? (int) $data['duration_minutes'] : null,
            'total_marks'      => $data['total_marks'] !== '' ? number_format((float) $data['total_marks'], 2, '.', '') : null,
            'passing_mark'     => $data['passing_mark'] !== '' ? number_format((float) $data['passing_mark'], 2, '.', '') : null,
            'settings'         => Exam::textToSettings($data['instructions']),
        ];
    }

    private static function normalizeDateTime(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        $value = str_replace('T', ' ', $value);

        return date('Y-m-d H:i:s', strtotime($value));
    }
}
