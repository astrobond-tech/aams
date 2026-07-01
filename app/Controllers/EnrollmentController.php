<?php

class EnrollmentController
{
    public function index(): void
    {
        require_auth();

        $status = $_GET['status'] ?? '';
        $allowed = ['enrolled', 'completed', 'dropped'];

        if ($status !== '' && !in_array($status, $allowed, true)) {
            $status = '';
        }

        view('enrollments.index', [
            'pageTitle'   => 'Enrollments — ' . app_config('name'),
            'enrollments' => Enrollment::allAdmin($status !== '' ? $status : null),
            'counts'      => Enrollment::statusCounts(),
            'filter'      => $status,
            'activeNav'   => 'enrollments',
            'success'     => flash('success'),
            'error'       => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('enrollments.form', [
            'pageTitle'  => 'Create Enrollment — ' . app_config('name'),
            'enrollment' => null,
            'students'   => Student::allForSelect(),
            'batches'    => Batch::allAdmin(),
            'activeNav'  => 'enrollments',
            'error'      => flash('error'),
            'old'        => $_SESSION['_old_enrollment'] ?? [],
        ]);

        unset($_SESSION['_old_enrollment']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedEnrollmentInput();
        $_SESSION['_old_enrollment'] = $data;

        $error = $this->validateEnrollment($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/enrollments/create');
        }

        if (!Enrollment::create($this->normalizeEnrollmentData($data))) {
            flash('error', 'Unable to create enrollment. Please try again.');
            redirect('/enrollments/create');
        }

        unset($_SESSION['_old_enrollment']);
        flash('success', 'Enrollment created successfully.');
        redirect('/enrollments');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $enrollment = Enrollment::find($id);

        if ($enrollment === null) {
            flash('error', 'Enrollment not found.');
            redirect('/enrollments');
        }

        view('enrollments.form', [
            'pageTitle'  => 'Edit Enrollment — ' . app_config('name'),
            'enrollment' => $enrollment,
            'students'   => Student::allForSelect(),
            'batches'    => Batch::allAdmin(),
            'activeNav'  => 'enrollments',
            'error'      => flash('error'),
            'old'        => $_SESSION['_old_enrollment'] ?? [],
        ]);

        unset($_SESSION['_old_enrollment']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $enrollment = Enrollment::find($id);

        if ($enrollment === null) {
            flash('error', 'Enrollment not found.');
            redirect('/enrollments');
        }

        $data = $this->validatedEnrollmentInput();
        $_SESSION['_old_enrollment'] = $data;

        $error = $this->validateEnrollment($data, $id);
        if ($error !== null) {
            flash('error', $error);
            redirect('/enrollments/edit?id=' . $id);
        }

        if (!Enrollment::update($id, $this->normalizeEnrollmentUpdateData($data))) {
            flash('error', 'Unable to update enrollment. Please try again.');
            redirect('/enrollments/edit?id=' . $id);
        }

        unset($_SESSION['_old_enrollment']);
        flash('success', 'Enrollment updated successfully.');
        redirect('/enrollments');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $enrollment = Enrollment::find($id);

        if ($enrollment === null) {
            flash('error', 'Enrollment not found.');
            redirect('/enrollments');
        }

        if (!Enrollment::delete($id)) {
            flash('error', 'Unable to delete enrollment. Please try again.');
            redirect('/enrollments');
        }

        flash('success', 'Enrollment deleted successfully.');
        redirect('/enrollments');
    }

    private function validatedEnrollmentInput(): array
    {
        return [
            'student_id'  => (int) ($_POST['student_id'] ?? 0),
            'batch_id'    => (int) ($_POST['batch_id'] ?? 0),
            'status'      => $_POST['status'] ?? 'enrolled',
            'final_grade' => trim($_POST['final_grade'] ?? ''),
        ];
    }

    private function validateEnrollment(array $data, ?int $editId = null): ?string
    {
        if ($data['student_id'] <= 0) {
            return 'Please select a student.';
        }

        if ($data['batch_id'] <= 0) {
            return 'Please select a batch.';
        }

        if (!in_array($data['status'], ['enrolled', 'completed', 'dropped'], true)) {
            return 'Invalid status selected.';
        }

        if (Student::find($data['student_id']) === null) {
            return 'Selected student is invalid.';
        }

        if (Batch::find($data['batch_id']) === null) {
            return 'Selected batch is invalid.';
        }

        if (Enrollment::activeExists($data['student_id'], $data['batch_id'], $editId)) {
            return 'This student is already enrolled in the selected batch.';
        }

        if ($data['status'] === 'enrolled') {
            $current = $editId !== null ? Enrollment::find($editId) : null;
            $alreadyInBatch = $current
                && (int) $current['batch_id'] === $data['batch_id']
                && $current['status'] === 'enrolled';

            if (!$alreadyInBatch && !Enrollment::batchHasCapacity($data['batch_id'])) {
                return 'Selected batch has reached its capacity.';
            }
        }

        if ($data['final_grade'] !== '' && (!is_numeric($data['final_grade']) || (float) $data['final_grade'] < 0 || (float) $data['final_grade'] > 100)) {
            return 'Final grade must be between 0 and 100.';
        }

        return null;
    }

    private function normalizeEnrollmentData(array $data): array
    {
        return [
            'student_id'  => $data['student_id'],
            'batch_id'    => $data['batch_id'],
            'enrolled_at' => date('Y-m-d H:i:s'),
            'status'      => $data['status'],
            'final_grade' => $data['final_grade'] !== '' ? number_format((float) $data['final_grade'], 2, '.', '') : null,
        ];
    }

    private function normalizeEnrollmentUpdateData(array $data): array
    {
        return [
            'student_id'  => $data['student_id'],
            'batch_id'    => $data['batch_id'],
            'status'      => $data['status'],
            'final_grade' => $data['final_grade'] !== '' ? number_format((float) $data['final_grade'], 2, '.', '') : null,
        ];
    }
}
