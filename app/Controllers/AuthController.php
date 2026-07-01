<?php

class AuthController
{
    public function loginForm(): void
    {
        if (is_logged_in()) {
            redirect('/dashboard');
        }

        view('auth.login', [
            'pageTitle' => 'Login — ' . app_config('name'),
            'error'     => flash('error'),
            'success'   => flash('success'),
            'username'  => $_SESSION['_old_login']['username'] ?? '',
        ]);

        unset($_SESSION['_old_login']);
    }

    public function login(): void
    {
        if (is_logged_in()) {
            redirect('/dashboard');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $_SESSION['_old_login'] = ['username' => $username];

        if ($username === '' || $password === '') {
            flash('error', 'Username and password are required.');
            redirect('/login');
        }

        $user = User::findByUsername($username);

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            flash('error', 'Invalid username or password.');
            redirect('/login');
        }

        if ($user['status'] !== 'active') {
            flash('error', 'Your account is not active. Contact an administrator.');
            redirect('/login');
        }

        User::updateLastLogin((int) $user['id']);

        unset($_SESSION['_old_login']);

        $_SESSION['user'] = [
            'id'         => (int) $user['id'],
            'username'   => $user['username'],
            'role_id'    => (int) $user['role_id'],
            'role_name'  => $user['role_name'] ?? null,
            'first_name' => $user['first_name'],
            'last_name'  => $user['last_name'],
            'email'      => $user['email'],
        ];

        redirect('/dashboard');
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        flash('success', 'You have been signed out.');
        redirect('/login');
    }
}
