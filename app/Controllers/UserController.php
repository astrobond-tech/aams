<?php

class UserController
{
    public function index(): void
    {
        require_auth();

        view('users.index', [
            'pageTitle' => 'Users — ' . app_config('name'),
            'users'     => User::all(),
            'activeNav' => 'users',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        view('users.create', [
            'pageTitle' => 'Create User — ' . app_config('name'),
            'roles'     => Role::all(),
            'branches'  => Branch::all(),
            'activeNav' => 'users',
            'error'     => flash('error'),
            'old'       => $_SESSION['_old_user'] ?? [],
        ]);

        unset($_SESSION['_old_user']);
    }

    public function store(): void
    {
        require_auth();

        $data = [
            'role_id'    => (int) ($_POST['role_id'] ?? 0),
            'branch_id'  => (int) ($_POST['branch_id'] ?? 0),
            'username'   => trim($_POST['username'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'password'   => $_POST['password'] ?? '',
            'first_name' => trim($_POST['first_name'] ?? ''),
            'last_name'  => trim($_POST['last_name'] ?? ''),
            'phone'      => trim($_POST['phone'] ?? ''),
            'status'     => $_POST['status'] ?? 'active',
        ];

        $_SESSION['_old_user'] = $data;
        unset($_SESSION['_old_user']['password']);

        if ($data['username'] === '') {
            flash('error', 'Username is required.');
            redirect('/users/create');
        }

        if (strlen($data['password']) < 6) {
            flash('error', 'Password must be at least 6 characters.');
            redirect('/users/create');
        }

        if ($data['role_id'] <= 0) {
            flash('error', 'Please select a role.');
            redirect('/users/create');
        }

        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
            redirect('/users/create');
        }

        if (!in_array($data['status'], ['active', 'inactive', 'suspended'], true)) {
            flash('error', 'Invalid status selected.');
            redirect('/users/create');
        }

        if (User::usernameExists($data['username'])) {
            flash('error', 'Username is already taken.');
            redirect('/users/create');
        }

        $saved = User::create([
            'role_id'       => $data['role_id'],
            'branch_id'     => $data['branch_id'] > 0 ? $data['branch_id'] : null,
            'username'      => $data['username'],
            'email'         => $data['email'] !== '' ? $data['email'] : null,
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'first_name'    => $data['first_name'] !== '' ? $data['first_name'] : null,
            'last_name'     => $data['last_name'] !== '' ? $data['last_name'] : null,
            'phone'         => $data['phone'] !== '' ? $data['phone'] : null,
            'status'        => $data['status'],
        ]);

        if (!$saved) {
            flash('error', 'Unable to create user. Please try again.');
            redirect('/users/create');
        }

        unset($_SESSION['_old_user']);
        flash('success', 'User "' . $data['username'] . '" created successfully.');
        redirect('/users');
    }
}
