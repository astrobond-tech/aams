<?php

class BatchController
{
    public function index(): void
    {
        require_auth();

        $status = $_GET['status'] ?? '';
        $allowed = ['upcoming', 'running', 'completed', 'cancelled'];

        if ($status !== '' && !in_array($status, $allowed, true)) {
            $status = '';
        }

        view('batches.index', [
            'pageTitle' => 'Batches — ' . app_config('name'),
            'batches'   => Batch::allAdmin($status !== '' ? $status : null),
            'counts'    => Batch::statusCounts(),
            'filter'    => $status,
            'activeNav' => 'batches',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('batches.form', [
            'pageTitle' => 'Create Batch — ' . app_config('name'),
            'batch'     => null,
            'courses'   => Course::allForBatchSelect(),
            'trainers'  => Trainer::allForSelect(),
            'branches'  => Branch::all(),
            'activeNav' => 'batches',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_batch'] ?? [],
        ]);

        unset($_SESSION['_old_batch']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedBatchInput();
        $_SESSION['_old_batch'] = $data;

        $error = $this->validateBatch($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/batches/create');
        }

        if (Batch::batchCodeExists($data['batch_code'])) {
            flash('error', 'Batch code is already in use.');
            redirect('/batches/create');
        }

        if (!Batch::create($this->normalizeBatchData($data))) {
            flash('error', 'Unable to create batch. Please try again.');
            redirect('/batches/create');
        }

        unset($_SESSION['_old_batch']);
        flash('success', 'Batch "' . $data['title'] . '" created successfully.');
        redirect('/batches');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $batch = Batch::find($id);

        if ($batch === null) {
            flash('error', 'Batch not found.');
            redirect('/batches');
        }

        view('batches.form', [
            'pageTitle' => 'Edit Batch — ' . app_config('name'),
            'batch'     => $batch,
            'courses'   => Course::allForBatchSelect(),
            'trainers'  => Trainer::allForSelect(),
            'branches'  => Branch::all(),
            'activeNav' => 'batches',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_batch'] ?? [],
        ]);

        unset($_SESSION['_old_batch']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $batch = Batch::find($id);

        if ($batch === null) {
            flash('error', 'Batch not found.');
            redirect('/batches');
        }

        $data = $this->validatedBatchInput();
        $_SESSION['_old_batch'] = $data;

        $error = $this->validateBatch($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/batches/edit?id=' . $id);
        }

        if (Batch::batchCodeExists($data['batch_code'], $id)) {
            flash('error', 'Batch code is already in use.');
            redirect('/batches/edit?id=' . $id);
        }

        if (!Batch::update($id, $this->normalizeBatchData($data))) {
            flash('error', 'Unable to update batch. Please try again.');
            redirect('/batches/edit?id=' . $id);
        }

        unset($_SESSION['_old_batch']);
        flash('success', 'Batch "' . $data['title'] . '" updated successfully.');
        redirect('/batches');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $batch = Batch::find($id);

        if ($batch === null) {
            flash('error', 'Batch not found.');
            redirect('/batches');
        }

        if (Batch::enrollmentCount($id) > 0) {
            flash('error', 'Cannot delete a batch that has enrollments.');
            redirect('/batches');
        }

        if (!Batch::delete($id)) {
            flash('error', 'Unable to delete batch. Please try again.');
            redirect('/batches');
        }

        flash('success', 'Batch deleted successfully.');
        redirect('/batches');
    }

    private function validatedBatchInput(): array
    {
        return [
            'course_id'   => (int) ($_POST['course_id'] ?? 0),
            'title'       => trim($_POST['title'] ?? ''),
            'batch_code'  => trim($_POST['batch_code'] ?? ''),
            'trainer_id'  => (int) ($_POST['trainer_id'] ?? 0),
            'branch_id'   => (int) ($_POST['branch_id'] ?? 0),
            'start_date'  => trim($_POST['start_date'] ?? ''),
            'end_date'    => trim($_POST['end_date'] ?? ''),
            'capacity'    => trim($_POST['capacity'] ?? ''),
            'status'      => $_POST['status'] ?? 'upcoming',
            'schedule'    => trim($_POST['schedule'] ?? ''),
        ];
    }

    private function validateBatch(array $data): ?string
    {
        if ($data['course_id'] <= 0) {
            return 'Please select a course.';
        }

        if ($data['title'] === '') {
            return 'Batch title is required.';
        }

        if ($data['batch_code'] === '') {
            return 'Batch code is required.';
        }

        if (strlen($data['batch_code']) > 100) {
            return 'Batch code must be 100 characters or less.';
        }

        if (!in_array($data['status'], ['upcoming', 'running', 'completed', 'cancelled'], true)) {
            return 'Invalid status selected.';
        }

        if ($data['start_date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['start_date'])) {
            return 'Please enter a valid start date.';
        }

        if ($data['end_date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['end_date'])) {
            return 'Please enter a valid end date.';
        }

        if ($data['start_date'] !== '' && $data['end_date'] !== '' && $data['end_date'] < $data['start_date']) {
            return 'End date cannot be before start date.';
        }

        if ($data['capacity'] !== '' && (!ctype_digit($data['capacity']) || (int) $data['capacity'] < 1)) {
            return 'Capacity must be a positive number.';
        }

        return null;
    }

    private function normalizeBatchData(array $data): array
    {
        $data['trainer_id'] = $data['trainer_id'] > 0 ? $data['trainer_id'] : null;
        $data['branch_id']  = $data['branch_id'] > 0 ? $data['branch_id'] : null;
        $data['start_date'] = $data['start_date'] !== '' ? $data['start_date'] : null;
        $data['end_date']   = $data['end_date'] !== '' ? $data['end_date'] : null;
        $data['capacity']   = $data['capacity'] !== '' ? (int) $data['capacity'] : null;
        $data['schedule']   = Batch::textToSchedule($data['schedule']);

        return $data;
    }
}
