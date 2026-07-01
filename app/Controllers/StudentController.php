<?php

class StudentController
{
    public function index(): void
    {
        require_auth();

        $status = $_GET['status'] ?? '';
        $allowed = ['active', 'completed', 'dropped', 'inactive'];

        if ($status !== '' && !in_array($status, $allowed, true)) {
            $status = '';
        }

        view('students.index', [
            'pageTitle' => 'Students — ' . app_config('name'),
            'students'  => Student::allAdmin($status !== '' ? $status : null),
            'counts'    => Student::statusCounts(),
            'filter'    => $status,
            'activeNav' => 'students',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('students.form', [
            'pageTitle' => 'Create Student — ' . app_config('name'),
            'student'   => null,
            'users'     => Student::availableUsers(),
            'branches'  => Branch::all(),
            'activeNav' => 'students',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_student'] ?? [],
        ]);

        unset($_SESSION['_old_student']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedStudentInput();
        $_SESSION['_old_student'] = $data;

        $error = $this->validateStudent($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/students/create');
        }

        if (Student::studentCodeExists($data['student_code'])) {
            flash('error', 'Student code is already in use.');
            redirect('/students/create');
        }

        if (!Student::create($this->normalizeStudentData($data))) {
            flash('error', 'Unable to create student. Please try again.');
            redirect('/students/create');
        }

        unset($_SESSION['_old_student']);
        flash('success', 'Student "' . $data['student_code'] . '" created successfully.');
        redirect('/students');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $student = Student::find($id);

        if ($student === null) {
            flash('error', 'Student not found.');
            redirect('/students');
        }

        $users = Student::availableUsers($id);
        if (!empty($student['user_id'])) {
            $linked = true;
            foreach ($users as $user) {
                if ((int) $user['id'] === (int) $student['user_id']) {
                    $linked = false;
                    break;
                }
            }
            if ($linked) {
                array_unshift($users, [
                    'id'         => $student['user_id'],
                    'username'   => $student['linked_username'] ?? '',
                    'first_name' => $student['first_name'] ?? '',
                    'last_name'  => $student['last_name'] ?? '',
                ]);
            }
        }

        view('students.form', [
            'pageTitle' => 'Edit Student — ' . app_config('name'),
            'student'   => $student,
            'users'     => $users,
            'branches'  => Branch::all(),
            'activeNav' => 'students',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_student'] ?? [],
        ]);

        unset($_SESSION['_old_student']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $student = Student::find($id);

        if ($student === null) {
            flash('error', 'Student not found.');
            redirect('/students');
        }

        $data = $this->validatedStudentInput();
        $_SESSION['_old_student'] = $data;

        $error = $this->validateStudent($data, $id);
        if ($error !== null) {
            flash('error', $error);
            redirect('/students/edit?id=' . $id);
        }

        if (Student::studentCodeExists($data['student_code'], $id)) {
            flash('error', 'Student code is already in use.');
            redirect('/students/edit?id=' . $id);
        }

        if (!Student::update($id, $this->normalizeStudentData($data))) {
            flash('error', 'Unable to update student. Please try again.');
            redirect('/students/edit?id=' . $id);
        }

        unset($_SESSION['_old_student']);
        flash('success', 'Student "' . $data['student_code'] . '" updated successfully.');
        redirect('/students');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $student = Student::find($id);

        if ($student === null) {
            flash('error', 'Student not found.');
            redirect('/students');
        }

        if (Student::isInUse($id)) {
            flash('error', 'Cannot delete a student linked to enrollments, guardians, invoices, or applications.');
            redirect('/students');
        }

        if (!Student::delete($id)) {
            flash('error', 'Unable to delete student. Please try again.');
            redirect('/students');
        }

        flash('success', 'Student deleted successfully.');
        redirect('/students');
    }

    private function validatedStudentInput(): array
    {
        return [
            'user_id'         => (int) ($_POST['user_id'] ?? 0),
            'student_code'    => trim($_POST['student_code'] ?? ''),
            'first_name'      => trim($_POST['first_name'] ?? ''),
            'last_name'       => trim($_POST['last_name'] ?? ''),
            'dob'             => trim($_POST['dob'] ?? ''),
            'gender'          => $_POST['gender'] ?? '',
            'phone'           => trim($_POST['phone'] ?? ''),
            'email'           => trim($_POST['email'] ?? ''),
            'admission_date'  => trim($_POST['admission_date'] ?? ''),
            'current_status'  => $_POST['current_status'] ?? 'active',
            'branch_id'       => (int) ($_POST['branch_id'] ?? 0),
        ];
    }

    private function validateStudent(array $data, ?int $editId = null): ?string
    {
        if ($data['student_code'] === '') {
            return 'Student code is required.';
        }

        if (strlen($data['student_code']) > 50) {
            return 'Student code must be 50 characters or less.';
        }

        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Please enter a valid email address.';
        }

        if ($data['gender'] !== '' && !in_array($data['gender'], ['male', 'female', 'other'], true)) {
            return 'Invalid gender selected.';
        }

        if (!in_array($data['current_status'], ['active', 'completed', 'dropped', 'inactive'], true)) {
            return 'Invalid status selected.';
        }

        if ($data['user_id'] > 0 && Student::userIdTaken($data['user_id'], $editId)) {
            return 'Selected user is already linked to another student profile.';
        }

        foreach (['dob' => 'date of birth', 'admission_date' => 'admission date'] as $field => $label) {
            if ($data[$field] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data[$field])) {
                return 'Please enter a valid ' . $label . '.';
            }
        }

        return null;
    }

    private function normalizeStudentData(array $data): array
    {
        $data['user_id']        = $data['user_id'] > 0 ? $data['user_id'] : null;
        $data['first_name']     = $data['first_name'] !== '' ? $data['first_name'] : null;
        $data['last_name']      = $data['last_name'] !== '' ? $data['last_name'] : null;
        $data['dob']            = $data['dob'] !== '' ? $data['dob'] : null;
        $data['gender']         = $data['gender'] !== '' ? $data['gender'] : null;
        $data['phone']          = $data['phone'] !== '' ? $data['phone'] : null;
        $data['email']          = $data['email'] !== '' ? $data['email'] : null;
        $data['admission_date'] = $data['admission_date'] !== '' ? $data['admission_date'] : null;
        $data['branch_id']      = $data['branch_id'] > 0 ? $data['branch_id'] : null;

        return $data;
    }
}
