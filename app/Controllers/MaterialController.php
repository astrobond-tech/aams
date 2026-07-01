<?php

class MaterialController
{
    public function index(): void
    {
        require_auth();

        $courseId = (int) ($_GET['course_id'] ?? 0);
        $lessonId = (int) ($_GET['lesson_id'] ?? 0);

        view('materials.index', [
            'pageTitle' => 'Materials — ' . app_config('name'),
            'materials' => Material::allAdmin(
                $courseId > 0 ? $courseId : null,
                $lessonId > 0 ? $lessonId : null
            ),
            'courses'   => Course::allForBatchSelect(),
            'courseId'  => $courseId,
            'lessonId'  => $lessonId,
            'activeNav' => 'materials',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        $courseId = (int) ($_GET['course_id'] ?? 0);
        $lessonId = (int) ($_GET['lesson_id'] ?? 0);
        $lessons = $courseId > 0 ? Lesson::forCourseSelect($courseId) : [];

        if ($lessonId > 0) {
            $lesson = Lesson::find($lessonId);
            if ($lesson !== null) {
                $courseId = (int) $lesson['course_id'];
                $lessons = Lesson::forCourseSelect($courseId);
            }
        }

        view('materials.form', [
            'pageTitle' => 'Add Material — ' . app_config('name'),
            'material'  => null,
            'courses'   => Course::allForBatchSelect(),
            'lessons'   => $lessons,
            'activeNav' => 'materials',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_material'] ?? [],
            'presetCourseId' => $courseId,
            'presetLessonId' => $lessonId,
        ]);

        unset($_SESSION['_old_material']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedMaterialInput();
        $_SESSION['_old_material'] = $data;

        $error = $this->validateMaterial($data);
        if ($error !== null) {
            flash('error', $error);
            redirect($this->createRedirectUrl($data));
        }

        $filePath = $this->handleFileUpload(null);
        if ($filePath === false) {
            flash('error', 'Unable to upload file. Check file type and size.');
            redirect($this->createRedirectUrl($data));
        }

        $data['file_path'] = $filePath ?? ($data['file_path'] !== '' ? $data['file_path'] : null);

        if ($data['file_path'] === null && $data['url'] === null) {
            flash('error', 'Provide a file upload, file path, or URL.');
            redirect($this->createRedirectUrl($data));
        }

        if (!Material::create($this->normalizeMaterialData($data))) {
            flash('error', 'Unable to create material.');
            redirect($this->createRedirectUrl($data));
        }

        unset($_SESSION['_old_material']);
        flash('success', 'Material added successfully.');
        redirect($this->indexRedirectUrl($data));
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $material = Material::find($id);

        if ($material === null) {
            flash('error', 'Material not found.');
            redirect('/materials');
        }

        $lessons = Lesson::forCourseSelect((int) $material['course_id']);

        view('materials.form', [
            'pageTitle'      => 'Edit Material — ' . app_config('name'),
            'material'       => $material,
            'courses'        => Course::allForBatchSelect(),
            'lessons'        => $lessons,
            'activeNav'      => 'materials',
            'error'          => flash('error'),
            'old'            => $_SESSION['_old_material'] ?? [],
            'presetCourseId' => 0,
            'presetLessonId' => 0,
        ]);

        unset($_SESSION['_old_material']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $material = Material::find($id);

        if ($material === null) {
            flash('error', 'Material not found.');
            redirect('/materials');
        }

        $data = $this->validatedMaterialInput();
        $_SESSION['_old_material'] = $data;

        $error = $this->validateMaterial($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/materials/edit?id=' . $id);
        }

        $filePath = $this->handleFileUpload($material['file_path'] ?? null);
        if ($filePath === false) {
            flash('error', 'Unable to upload file. Check file type and size.');
            redirect('/materials/edit?id=' . $id);
        }

        if ($filePath !== null) {
            $data['file_path'] = $filePath;
        } else {
            $data['file_path'] = $data['file_path'] !== '' ? $data['file_path'] : ($material['file_path'] ?? null);
        }

        if ($data['file_path'] === null && $data['url'] === null) {
            flash('error', 'Provide a file upload, file path, or URL.');
            redirect('/materials/edit?id=' . $id);
        }

        if (!Material::update($id, $this->normalizeMaterialData($data))) {
            flash('error', 'Unable to update material.');
            redirect('/materials/edit?id=' . $id);
        }

        unset($_SESSION['_old_material']);
        flash('success', 'Material updated successfully.');
        redirect($this->indexRedirectUrl($data));
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $material = Material::find($id);
        $returnUrl = $_POST['return_url'] ?? '/materials';

        if ($material === null) {
            flash('error', 'Material not found.');
            redirect($returnUrl);
        }

        if (!Material::delete($id)) {
            flash('error', 'Unable to delete material.');
            redirect($returnUrl);
        }

        flash('success', 'Material deleted successfully.');
        redirect($returnUrl);
    }

    public function quickStore(): void
    {
        require_auth();

        $lessonId = (int) ($_POST['lesson_id'] ?? 0);
        $lesson = Lesson::find($lessonId);

        if ($lesson === null) {
            flash('error', 'Lesson not found.');
            redirect('/lessons');
        }

        $data = [
            'course_id'  => (int) $lesson['course_id'],
            'lesson_id'  => $lessonId,
            'title'      => trim($_POST['title'] ?? ''),
            'type'       => $_POST['type'] ?? 'document',
            'url'        => trim($_POST['url'] ?? ''),
            'file_path'  => '',
            'duration'   => trim($_POST['duration'] ?? ''),
        ];

        if ($data['title'] === '') {
            flash('error', 'Material title is required.');
            redirect('/lessons/materials?id=' . $lessonId);
        }

        if (!in_array($data['type'], Material::types(), true)) {
            flash('error', 'Invalid material type.');
            redirect('/lessons/materials?id=' . $lessonId);
        }

        $filePath = $this->handleFileUpload(null);
        if ($filePath === false) {
            flash('error', 'Unable to upload file.');
            redirect('/lessons/materials?id=' . $lessonId);
        }

        $data['file_path'] = $filePath;

        if ($data['file_path'] === null && $data['url'] === '') {
            flash('error', 'Provide a file or URL.');
            redirect('/lessons/materials?id=' . $lessonId);
        }

        $data['url'] = $data['url'] !== '' ? $data['url'] : null;

        if (!Material::create($this->normalizeMaterialData($data))) {
            flash('error', 'Unable to add material.');
            redirect('/lessons/materials?id=' . $lessonId);
        }

        flash('success', 'Material added to lesson.');
        redirect('/lessons/materials?id=' . $lessonId);
    }

    private function validatedMaterialInput(): array
    {
        return [
            'course_id'  => (int) ($_POST['course_id'] ?? 0),
            'lesson_id'  => (int) ($_POST['lesson_id'] ?? 0),
            'title'      => trim($_POST['title'] ?? ''),
            'type'       => $_POST['type'] ?? 'document',
            'file_path'  => trim($_POST['file_path'] ?? ''),
            'url'        => trim($_POST['url'] ?? ''),
            'duration'   => trim($_POST['duration'] ?? ''),
        ];
    }

    private function validateMaterial(array $data): ?string
    {
        if ($data['title'] === '') {
            return 'Material title is required.';
        }

        if ($data['course_id'] <= 0 || Course::find($data['course_id']) === null) {
            return 'Please select a valid course.';
        }

        if ($data['lesson_id'] > 0 && Lesson::find($data['lesson_id']) === null) {
            return 'Selected lesson not found.';
        }

        if ($data['lesson_id'] > 0) {
            $lesson = Lesson::find($data['lesson_id']);
            if ($lesson !== null && (int) $lesson['course_id'] !== $data['course_id']) {
                return 'Selected lesson does not belong to this course.';
            }
        }

        if (!in_array($data['type'], Material::types(), true)) {
            return 'Invalid material type.';
        }

        if ($data['duration'] !== '' && (!ctype_digit($data['duration']) || (int) $data['duration'] < 0)) {
            return 'Duration must be a non-negative number of minutes.';
        }

        return null;
    }

    private function normalizeMaterialData(array $data): array
    {
        return [
            'course_id'  => $data['course_id'],
            'lesson_id'  => $data['lesson_id'] > 0 ? $data['lesson_id'] : null,
            'title'      => $data['title'],
            'type'       => $data['type'],
            'file_path'  => $data['file_path'] ?? null,
            'url'        => ($data['url'] ?? '') !== '' ? $data['url'] : null,
            'duration'   => ($data['duration'] ?? '') !== '' ? (int) $data['duration'] : null,
        ];
    }

    /**
     * @return string|null|false New relative path, null if no upload, false on failure
     */
    private function handleFileUpload(?string $existingPath)
    {
        if (empty($_FILES['file']['name']) || (int) ($_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ((int) $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $allowed = ['pdf', 'ppt', 'pptx', 'doc', 'docx', 'mp4', 'webm', 'jpg', 'jpeg', 'png', 'zip'];
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            return false;
        }

        if ($_FILES['file']['size'] > 50 * 1024 * 1024) {
            return false;
        }

        $dir = __DIR__ . '/../../public/uploads/materials';
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            return false;
        }

        $filename = uniqid('mat_', true) . '.' . $ext;
        $target = $dir . '/' . $filename;

        if (!move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
            return false;
        }

        return 'uploads/materials/' . $filename;
    }

    private function createRedirectUrl(array $data): string
    {
        $url = '/materials/create?course_id=' . (int) $data['course_id'];
        if ((int) ($data['lesson_id'] ?? 0) > 0) {
            $url .= '&lesson_id=' . (int) $data['lesson_id'];
        }

        return $url;
    }

    private function indexRedirectUrl(array $data): string
    {
        $params = [];
        if ((int) $data['course_id'] > 0) {
            $params[] = 'course_id=' . (int) $data['course_id'];
        }
        if ((int) ($data['lesson_id'] ?? 0) > 0) {
            $params[] = 'lesson_id=' . (int) $data['lesson_id'];
        }

        return '/materials' . ($params !== [] ? '?' . implode('&', $params) : '');
    }
}
