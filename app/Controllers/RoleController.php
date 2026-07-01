<?php

class RoleController
{
    public function index(): void
    {
        require_auth();

        view('roles.index', [
            'pageTitle' => 'Roles — ' . app_config('name'),
            'roles'     => Role::allWithStats(),
            'activeNav' => 'roles',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('roles.form', [
            'pageTitle' => 'Create Role — ' . app_config('name'),
            'role'      => null,
            'activeNav' => 'roles',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_role'] ?? [],
        ]);

        unset($_SESSION['_old_role']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedRoleInput();
        $_SESSION['_old_role'] = $data;

        if ($data['name'] === '') {
            flash('error', 'Role name is required.');
            redirect('/roles/create');
        }

        if (strlen($data['name']) > 50) {
            flash('error', 'Role name must be 50 characters or less.');
            redirect('/roles/create');
        }

        if (Role::nameExists($data['name'])) {
            flash('error', 'A role with this name already exists.');
            redirect('/roles/create');
        }

        if (!Role::create($data)) {
            flash('error', 'Unable to create role. Please try again.');
            redirect('/roles/create');
        }

        unset($_SESSION['_old_role']);
        flash('success', 'Role "' . $data['name'] . '" created successfully.');
        redirect('/roles');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $role = Role::find($id);

        if ($role === null) {
            flash('error', 'Role not found.');
            redirect('/roles');
        }

        view('roles.form', [
            'pageTitle' => 'Edit Role — ' . app_config('name'),
            'role'      => $role,
            'activeNav' => 'roles',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_role'] ?? [],
        ]);

        unset($_SESSION['_old_role']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $role = Role::find($id);

        if ($role === null) {
            flash('error', 'Role not found.');
            redirect('/roles');
        }

        $data = $this->validatedRoleInput();
        $_SESSION['_old_role'] = $data;

        if ($data['name'] === '') {
            flash('error', 'Role name is required.');
            redirect('/roles/edit?id=' . $id);
        }

        if (strlen($data['name']) > 50) {
            flash('error', 'Role name must be 50 characters or less.');
            redirect('/roles/edit?id=' . $id);
        }

        if (Role::nameExists($data['name'], $id)) {
            flash('error', 'A role with this name already exists.');
            redirect('/roles/edit?id=' . $id);
        }

        if (!Role::update($id, $data)) {
            flash('error', 'Unable to update role. Please try again.');
            redirect('/roles/edit?id=' . $id);
        }

        unset($_SESSION['_old_role']);
        flash('success', 'Role "' . $data['name'] . '" updated successfully.');
        redirect('/roles');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $role = Role::find($id);

        if ($role === null) {
            flash('error', 'Role not found.');
            redirect('/roles');
        }

        if (Role::userCount($id) > 0) {
            flash('error', 'Cannot delete a role that is assigned to users.');
            redirect('/roles');
        }

        if (!Role::delete($id)) {
            flash('error', 'Unable to delete role. Please try again.');
            redirect('/roles');
        }

        flash('success', 'Role "' . $role['name'] . '" deleted successfully.');
        redirect('/roles');
    }

    private function validatedRoleInput(): array
    {
        return [
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? '') ?: null,
        ];
    }
}
