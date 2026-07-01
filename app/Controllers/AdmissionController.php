<?php

class AdmissionController
{
    public function index(): void
    {
        require_auth();

        $status = $_GET['status'] ?? '';
        $allowed = ['pending', 'accepted', 'rejected'];

        if ($status !== '' && !in_array($status, $allowed, true)) {
            $status = '';
        }

        view('admissions.index', [
            'pageTitle'   => 'Admissions — ' . app_config('name'),
            'applications'=> AdmissionApplication::allAdmin($status !== '' ? $status : null),
            'counts'      => AdmissionApplication::statusCounts(),
            'filter'      => $status,
            'activeNav'   => 'admissions',
            'success'     => flash('success'),
            'error'       => flash('error'),
        ]);
    }

    public function show(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $application = AdmissionApplication::find($id);

        if ($application === null) {
            flash('error', 'Application not found.');
            redirect('/admissions');
        }

        view('admissions.show', [
            'pageTitle'   => 'Application #' . $id . ' — ' . app_config('name'),
            'application' => $application,
            'activeNav'   => 'admissions',
            'success'     => flash('success'),
            'error'       => flash('error'),
        ]);
    }

    public function updateStatus(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $application = AdmissionApplication::find($id);

        if ($application === null) {
            flash('error', 'Application not found.');
            redirect('/admissions');
        }

        if (!in_array($status, ['pending', 'accepted', 'rejected'], true)) {
            flash('error', 'Invalid status selected.');
            redirect('/admissions/show?id=' . $id);
        }

        if (!AdmissionApplication::updateStatus($id, $status)) {
            flash('error', 'Unable to update application status.');
            redirect('/admissions/show?id=' . $id);
        }

        flash('success', 'Application status updated to "' . ucfirst($status) . '".');
        redirect('/admissions/show?id=' . $id);
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $application = AdmissionApplication::find($id);

        if ($application === null) {
            flash('error', 'Application not found.');
            redirect('/admissions');
        }

        if (!AdmissionApplication::delete($id)) {
            flash('error', 'Unable to delete application.');
            redirect('/admissions');
        }

        flash('success', 'Application deleted successfully.');
        redirect('/admissions');
    }
}
