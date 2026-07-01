<?php

class LessonController
{
    public function index(): void
    {
        require_auth();

        $courseId = (int) ($_GET['course_id'] ?? 0);
        $course = $courseId > 0 ? Course::find($courseId) : null;

        view('lessons.index', [
            'pageTitle' => 'Lessons — ' . app_config('name'),
            'lessons'   => Lesson::allAdmin($courseId > 0 ? $courseId : null),
            'courses'   => Course::allForBatchSelect(),
            'courseId'  => $courseId,
            'course'    => $course,
            'activeNav' => 'lessons',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        $courseId = (int) ($_GET['course_id'] ?? 0);

        view('lessons.form', [
            'pageTitle' => 'Create Lesson — ' . app_config('name'),
            'lesson'    => null,
            'courses'   => Course::allForBatchSelect(),
            'activeNav' => 'lessons',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_lesson'] ?? [],
            'presetCourseId' => $courseId,
        ]);

        unset($_SESSION['_old_lesson']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedLessonInput();
        $_SESSION['_old_lesson'] = $data;

        $error = $this->validateLesson($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/lessons/create' . ($data['course_id'] > 0 ? '?course_id=' . $data['course_id'] : ''));
        }

        if (!Lesson::create($this->normalizeLessonData($data))) {
            flash('error', 'Unable to create lesson.');
            redirect('/lessons/create');
        }

        unset($_SESSION['_old_lesson']);
        flash('success', 'Lesson created successfully.');
        redirect('/lessons' . ($data['course_id'] > 0 ? '?course_id=' . $data['course_id'] : ''));
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $lesson = Lesson::find($id);

        if ($lesson === null) {
            flash('error', 'Lesson not found.');
            redirect('/lessons');
        }

        view('lessons.form', [
            'pageTitle'      => 'Edit Lesson — ' . app_config('name'),
            'lesson'         => $lesson,
            'courses'        => Course::allForBatchSelect(),
            'activeNav'      => 'lessons',
            'error'          => flash('error'),
            'old'            => $_SESSION['_old_lesson'] ?? [],
            'presetCourseId' => 0,
        ]);

        unset($_SESSION['_old_lesson']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $lesson = Lesson::find($id);

        if ($lesson === null) {
            flash('error', 'Lesson not found.');
            redirect('/lessons');
        }

        $data = $this->validatedLessonInput();
        $_SESSION['_old_lesson'] = $data;

        $error = $this->validateLesson($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/lessons/edit?id=' . $id);
        }

        if (!Lesson::update($id, $this->normalizeLessonData($data))) {
            flash('error', 'Unable to update lesson.');
            redirect('/lessons/edit?id=' . $id);
        }

        unset($_SESSION['_old_lesson']);
        flash('success', 'Lesson updated successfully.');
        redirect('/lessons' . ($data['course_id'] > 0 ? '?course_id=' . $data['course_id'] : ''));
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);

        if (Lesson::find($id) === null) {
            flash('error', 'Lesson not found.');
            redirect('/lessons');
        }

        if (!Lesson::delete($id)) {
            flash('error', 'Unable to delete lesson.');
            redirect('/lessons');
        }

        flash('success', 'Lesson and its materials deleted successfully.');
        redirect('/lessons');
    }

    public function materials(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $lesson = Lesson::find($id);

        if ($lesson === null) {
            flash('error', 'Lesson not found.');
            redirect('/lessons');
        }

        view('lessons.materials', [
            'pageTitle' => 'Lesson Materials — ' . app_config('name'),
            'lesson'    => $lesson,
            'materials' => Material::forLesson($id),
            'activeNav' => 'lessons',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    private function validatedLessonInput(): array
    {
        return [
            'course_id'   => (int) ($_POST['course_id'] ?? 0),
            'title'       => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'order_index' => trim($_POST['order_index'] ?? ''),
        ];
    }

    private function validateLesson(array $data): ?string
    {
        if ($data['title'] === '') {
            return 'Lesson title is required.';
        }

        if ($data['course_id'] <= 0 || Course::find($data['course_id']) === null) {
            return 'Please select a valid course.';
        }

        if ($data['order_index'] !== '' && (!ctype_digit($data['order_index']) || (int) $data['order_index'] < 0)) {
            return 'Order must be a non-negative number.';
        }

        return null;
    }

    private function normalizeLessonData(array $data): array
    {
        return [
            'course_id'   => $data['course_id'],
            'title'       => $data['title'],
            'description' => $data['description'] !== '' ? $data['description'] : null,
            'order_index' => $data['order_index'] !== '' ? (int) $data['order_index'] : null,
        ];
    }
}
