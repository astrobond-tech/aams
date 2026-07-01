<?php

class BranchController
{
    public function index(): void
    {
        require_auth();

        view('branches.index', [
            'pageTitle' => 'Branches — ' . app_config('name'),
            'branches'  => Branch::allWithStats(),
            'activeNav' => 'branches',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('branches.form', [
            'pageTitle' => 'Create Branch — ' . app_config('name'),
            'branch'    => null,
            'activeNav' => 'branches',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_branch'] ?? [],
        ]);

        unset($_SESSION['_old_branch']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedBranchInput();
        $_SESSION['_old_branch'] = $data;

        $error = $this->validateBranch($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/branches/create');
        }

        if (Branch::codeExists($data['code'])) {
            flash('error', 'Branch code is already in use.');
            redirect('/branches/create');
        }

        if (!Branch::create($this->normalizeBranchData($data))) {
            flash('error', 'Unable to create branch. Please try again.');
            redirect('/branches/create');
        }

        unset($_SESSION['_old_branch']);
        flash('success', 'Branch "' . $data['name'] . '" created successfully.');
        redirect('/branches');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $branch = Branch::find($id);

        if ($branch === null) {
            flash('error', 'Branch not found.');
            redirect('/branches');
        }

        view('branches.form', [
            'pageTitle' => 'Edit Branch — ' . app_config('name'),
            'branch'    => $branch,
            'activeNav' => 'branches',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_branch'] ?? [],
        ]);

        unset($_SESSION['_old_branch']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $branch = Branch::find($id);

        if ($branch === null) {
            flash('error', 'Branch not found.');
            redirect('/branches');
        }

        $data = $this->validatedBranchInput();
        $_SESSION['_old_branch'] = $data;

        $error = $this->validateBranch($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/branches/edit?id=' . $id);
        }

        if (Branch::codeExists($data['code'], $id)) {
            flash('error', 'Branch code is already in use.');
            redirect('/branches/edit?id=' . $id);
        }

        if (!Branch::update($id, $this->normalizeBranchData($data))) {
            flash('error', 'Unable to update branch. Please try again.');
            redirect('/branches/edit?id=' . $id);
        }

        unset($_SESSION['_old_branch']);
        flash('success', 'Branch "' . $data['name'] . '" updated successfully.');
        redirect('/branches');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $branch = Branch::find($id);

        if ($branch === null) {
            flash('error', 'Branch not found.');
            redirect('/branches');
        }

        if (Branch::isInUse($id)) {
            flash('error', 'Cannot delete a branch that is linked to users, batches, students, or applications.');
            redirect('/branches');
        }

        if (!Branch::delete($id)) {
            flash('error', 'Unable to delete branch. Please try again.');
            redirect('/branches');
        }

        flash('success', 'Branch "' . $branch['name'] . '" deleted successfully.');
        redirect('/branches');
    }

    private function validatedBranchInput(): array
    {
        return [
            'name'    => trim($_POST['name'] ?? ''),
            'code'    => trim($_POST['code'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'phone'   => trim($_POST['phone'] ?? ''),
            'email'   => trim($_POST['email'] ?? ''),
        ];
    }

    private function validateBranch(array $data): ?string
    {
        if ($data['name'] === '') {
            return 'Branch name is required.';
        }

        if (strlen($data['name']) > 150) {
            return 'Branch name must be 150 characters or less.';
        }

        if ($data['code'] === '') {
            return 'Branch code is required.';
        }

        if (strlen($data['code']) > 50) {
            return 'Branch code must be 50 characters or less.';
        }

        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Please enter a valid email address.';
        }

        return null;
    }

    private function normalizeBranchData(array $data): array
    {
        $data['address'] = $data['address'] !== '' ? $data['address'] : null;
        $data['phone']   = $data['phone'] !== '' ? $data['phone'] : null;
        $data['email']   = $data['email'] !== '' ? $data['email'] : null;

        return $data;
    }
}
