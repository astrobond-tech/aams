<?php

class CourseController
{
    public function index(): void
    {
        require_auth();

        view('courses.index', [
            'pageTitle' => 'Courses — ' . app_config('name'),
            'courses'   => Course::allAdmin(),
            'activeNav' => 'courses',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('courses.form', [
            'pageTitle'  => 'Create Course — ' . app_config('name'),
            'course'     => null,
            'categories' => CourseCategory::all(),
            'activeNav'  => 'courses',
            'error'      => flash('error'),
            'old'        => $_SESSION['_old_course'] ?? [],
        ]);

        unset($_SESSION['_old_course']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedCourseInput();
        $_SESSION['_old_course'] = $data;

        $error = $this->validateCourse($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/courses/create');
        }

        if (Course::codeExists($data['code'])) {
            flash('error', 'Course code is already in use.');
            redirect('/courses/create');
        }

        $data['created_by'] = auth_user()['id'] ?? null;

        $imagePath = $this->handleImageUpload(null);
        if ($imagePath === false) {
            flash('error', 'Unable to upload image. Use JPG, PNG, or WebP under 3MB.');
            redirect('/courses/create');
        }

        $data = $this->normalizeCourseData($data);
        $data['image_path'] = $imagePath;

        if (!Course::create($data)) {
            flash('error', 'Unable to create course. Please try again.');
            redirect('/courses/create');
        }

        unset($_SESSION['_old_course']);
        flash('success', 'Course "' . $data['title'] . '" created successfully.');
        redirect('/courses');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $course = Course::find($id);

        if ($course === null) {
            flash('error', 'Course not found.');
            redirect('/courses');
        }

        view('courses.form', [
            'pageTitle'  => 'Edit Course — ' . app_config('name'),
            'course'     => $course,
            'categories' => CourseCategory::all(),
            'activeNav'  => 'courses',
            'error'      => flash('error'),
            'old'        => $_SESSION['_old_course'] ?? [],
        ]);

        unset($_SESSION['_old_course']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $course = Course::find($id);

        if ($course === null) {
            flash('error', 'Course not found.');
            redirect('/courses');
        }

        $data = $this->validatedCourseInput();
        $_SESSION['_old_course'] = $data;

        $error = $this->validateCourse($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/courses/edit?id=' . $id);
        }

        if (Course::codeExists($data['code'], $id)) {
            flash('error', 'Course code is already in use.');
            redirect('/courses/edit?id=' . $id);
        }

        $imagePath = $this->handleImageUpload($course['image_path'] ?? null);
        if ($imagePath === false) {
            flash('error', 'Unable to upload image. Use JPG, PNG, or WebP under 3MB.');
            redirect('/courses/edit?id=' . $id);
        }

        $data = $this->normalizeCourseData($data);
        $data['image_path'] = $imagePath;

        if (!Course::update($id, $data)) {
            flash('error', 'Unable to update course. Please try again.');
            redirect('/courses/edit?id=' . $id);
        }

        unset($_SESSION['_old_course']);
        flash('success', 'Course "' . $data['title'] . '" updated successfully.');
        redirect('/courses');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $course = Course::find($id);

        if ($course === null) {
            flash('error', 'Course not found.');
            redirect('/courses');
        }

        if (Course::batchCount($id) > 0) {
            flash('error', 'Cannot delete a course that has batches assigned.');
            redirect('/courses');
        }

        if (!Course::delete($id)) {
            flash('error', 'Unable to delete course. Please try again.');
            redirect('/courses');
        }

        flash('success', 'Course "' . $course['title'] . '" deleted successfully.');
        redirect('/courses');
    }

    private function validatedCourseInput(): array
    {
        return [
            'category_id'       => (int) ($_POST['category_id'] ?? 0),
            'title'             => trim($_POST['title'] ?? ''),
            'code'              => trim($_POST['code'] ?? ''),
            'short_description' => trim($_POST['short_description'] ?? '') ?: null,
            'full_description'  => trim($_POST['full_description'] ?? '') ?: null,
            'duration_hours'    => trim($_POST['duration_hours'] ?? ''),
            'price'             => trim($_POST['price'] ?? '0'),
            'discount'          => trim($_POST['discount'] ?? '0'),
            'offer'             => trim($_POST['offer'] ?? ''),
            'scholarship'       => trim($_POST['scholarship'] ?? '0'),
            'published'         => isset($_POST['published']) ? 1 : 0,
        ];
    }

    private function validateCourse(array $data): ?string
    {
        if ($data['title'] === '') {
            return 'Course title is required.';
        }

        if ($data['code'] === '') {
            return 'Course code is required.';
        }

        if (strlen($data['code']) > 100) {
            return 'Course code must be 100 characters or less.';
        }

        if ($data['duration_hours'] !== '' && (!ctype_digit($data['duration_hours']) || (int) $data['duration_hours'] < 0)) {
            return 'Duration must be a valid number of hours.';
        }

        if (!is_numeric($data['price']) || (float) $data['price'] < 0) {
            return 'Price must be a valid amount.';
        }

        if (!is_numeric($data['discount']) || (float) $data['discount'] < 0 || (float) $data['discount'] > 100) {
            return 'Discount must be between 0 and 100 percent.';
        }

        if (!is_numeric($data['scholarship']) || (float) $data['scholarship'] < 0) {
            return 'Scholarship amount must be a valid non-negative amount.';
        }

        if (strlen($data['offer']) > 255) {
            return 'Offer text must be 255 characters or less.';
        }

        return null;
    }

    private function normalizeCourseData(array $data): array
    {
        $data['category_id'] = $data['category_id'] > 0 ? $data['category_id'] : null;
        $data['duration_hours'] = $data['duration_hours'] !== '' ? (int) $data['duration_hours'] : null;
        $data['price'] = number_format((float) $data['price'], 2, '.', '');
        $data['discount'] = number_format((float) $data['discount'], 2, '.', '');
        $data['offer'] = $data['offer'] !== '' ? $data['offer'] : null;
        $data['scholarship'] = number_format((float) $data['scholarship'], 2, '.', '');

        return $data;
    }

    /**
     * @return string|null|false New relative path, null if no upload, false on failure
     */
    private function handleImageUpload(?string $existingPath)
    {
        if (empty($_FILES['image']['name']) || (int) ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $existingPath;
        }

        if ((int) $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            return false;
        }

        if ($_FILES['image']['size'] > 3 * 1024 * 1024) {
            return false;
        }

        $dir = __DIR__ . '/../../public/uploads/courses';
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            return false;
        }

        $filename = uniqid('course_', true) . '.' . $ext;
        $target = $dir . '/' . $filename;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            return false;
        }

        return 'uploads/courses/' . $filename;
    }
}
