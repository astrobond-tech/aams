<?php

class DashboardController
{
    public function index(): void
    {
        require_auth();

        view('dashboard.index', [
            'pageTitle' => 'Dashboard — ' . app_config('name'),
            'user'      => auth_user(),
            'activeNav' => 'dashboard',
        ]);
    }
}
