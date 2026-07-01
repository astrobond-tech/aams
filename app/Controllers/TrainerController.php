<?php

class TrainerController
{
    public function index(): void
    {
        require_auth();

        view('trainers.index', [
            'pageTitle' => 'Trainers — ' . app_config('name'),
            'trainers'  => Trainer::allAdmin(),
            'activeNav' => 'trainers',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('trainers.form', [
            'pageTitle' => 'Create Trainer — ' . app_config('name'),
            'trainer'   => null,
            'users'     => Trainer::availableUsers(),
            'activeNav' => 'trainers',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_trainer'] ?? [],
        ]);

        unset($_SESSION['_old_trainer']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedTrainerInput();
        $_SESSION['_old_trainer'] = $data;

        $error = $this->validateTrainer($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/trainers/create');
        }

        $photoPath = $this->handlePhotoUpload(null);
        if ($photoPath === false) {
            flash('error', 'Unable to upload photo. Use JPG, PNG, or WebP under 3MB.');
            redirect('/trainers/create');
        }

        if (!Trainer::create($this->normalizeTrainerData($data, $photoPath))) {
            flash('error', 'Unable to create trainer. Please try again.');
            redirect('/trainers/create');
        }

        unset($_SESSION['_old_trainer']);
        flash('success', 'Trainer profile created successfully.');
        redirect('/trainers');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $trainer = Trainer::find($id);

        if ($trainer === null) {
            flash('error', 'Trainer not found.');
            redirect('/trainers');
        }

        view('trainers.form', [
            'pageTitle' => 'Edit Trainer — ' . app_config('name'),
            'trainer'   => $trainer,
            'users'     => Trainer::availableUsers($id),
            'activeNav' => 'trainers',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_trainer'] ?? [],
        ]);

        unset($_SESSION['_old_trainer']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $trainer = Trainer::find($id);

        if ($trainer === null) {
            flash('error', 'Trainer not found.');
            redirect('/trainers');
        }

        $data = $this->validatedTrainerInput();
        $_SESSION['_old_trainer'] = $data;

        $error = $this->validateTrainer($data, $id);
        if ($error !== null) {
            flash('error', $error);
            redirect('/trainers/edit?id=' . $id);
        }

        $photoPath = $this->handlePhotoUpload($trainer['photo_path'] ?? null);
        if ($photoPath === false) {
            flash('error', 'Unable to upload photo. Use JPG, PNG, or WebP under 3MB.');
            redirect('/trainers/edit?id=' . $id);
        }

        if (!Trainer::update($id, $this->normalizeTrainerData($data, $photoPath))) {
            flash('error', 'Unable to update trainer. Please try again.');
            redirect('/trainers/edit?id=' . $id);
        }

        unset($_SESSION['_old_trainer']);
        flash('success', 'Trainer profile updated successfully.');
        redirect('/trainers');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $trainer = Trainer::find($id);

        if ($trainer === null) {
            flash('error', 'Trainer not found.');
            redirect('/trainers');
        }

        if (Trainer::batchCount($id) > 0) {
            flash('error', 'Cannot delete a trainer assigned to batches.');
            redirect('/trainers');
        }

        if (!Trainer::delete($id)) {
            flash('error', 'Unable to delete trainer. Please try again.');
            redirect('/trainers');
        }

        flash('success', 'Trainer deleted successfully.');
        redirect('/trainers');
    }

    private function validatedTrainerInput(): array
    {
        return [
            'user_id'     => (int) ($_POST['user_id'] ?? 0),
            'bio'         => trim($_POST['bio'] ?? ''),
            'specialties' => trim($_POST['specialties'] ?? ''),
            'hired_at'    => trim($_POST['hired_at'] ?? ''),
        ];
    }

    private function validateTrainer(array $data, ?int $editId = null): ?string
    {
        if ($data['user_id'] > 0 && Trainer::userIdTaken($data['user_id'], $editId)) {
            return 'Selected user is already linked to another trainer profile.';
        }

        if ($data['hired_at'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['hired_at'])) {
            return 'Please enter a valid hire date.';
        }

        return null;
    }

    private function normalizeTrainerData(array $data, ?string $photoPath = null): array
    {
        $data['user_id']     = $data['user_id'] > 0 ? $data['user_id'] : null;
        $data['photo_path']  = $photoPath;
        $data['bio']         = $data['bio'] !== '' ? $data['bio'] : null;
        $data['specialties'] = $data['specialties'] !== '' ? $data['specialties'] : null;
        $data['hired_at']    = $data['hired_at'] !== '' ? $data['hired_at'] : null;

        return $data;
    }

    /**
     * @return string|null|false New relative path, null if no upload, false on failure
     */
    private function handlePhotoUpload(?string $existingPath)
    {
        if (empty($_FILES['photo']['name']) || (int) ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $existingPath;
        }

        if ((int) $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            return false;
        }

        if ($_FILES['photo']['size'] > 3 * 1024 * 1024) {
            return false;
        }

        $dir = __DIR__ . '/../../public/uploads/trainers';
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            return false;
        }

        $filename = uniqid('trainer_', true) . '.' . $ext;
        $target = $dir . '/' . $filename;

        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            return false;
        }

        return 'uploads/trainers/' . $filename;
    }
}
