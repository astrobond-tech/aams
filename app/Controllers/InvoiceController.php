<?php

class InvoiceController
{
    public function index(): void
    {
        require_auth();

        $status = $_GET['status'] ?? '';
        $studentId = (int) ($_GET['student_id'] ?? 0);
        $allowed = ['unpaid', 'partial', 'paid', 'cancelled'];

        if ($status !== '' && !in_array($status, $allowed, true)) {
            $status = '';
        }

        view('invoices.index', [
            'pageTitle' => 'Invoices — ' . app_config('name'),
            'invoices'  => Invoice::allAdmin($status !== '' ? $status : null, $studentId > 0 ? $studentId : null),
            'counts'    => Invoice::statusCounts(),
            'students'  => Student::allForSelect(),
            'filter'    => $status,
            'studentId' => $studentId,
            'activeNav' => 'invoices',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function show(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $invoice = Invoice::find($id);

        if ($invoice === null) {
            flash('error', 'Invoice not found.');
            redirect('/invoices');
        }

        view('invoices.show', [
            'pageTitle' => 'Invoice ' . $invoice['invoice_no'] . ' — ' . app_config('name'),
            'invoice'   => $invoice,
            'payments'  => Payment::forInvoice($id),
            'activeNav' => 'invoices',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        $studentId = (int) ($_GET['student_id'] ?? 0);

        view('invoices.form', [
            'pageTitle'      => 'Create Invoice — ' . app_config('name'),
            'invoice'        => null,
            'students'       => Student::allForSelect(),
            'suggestedNo'    => Invoice::nextInvoiceNo(),
            'activeNav'      => 'invoices',
            'error'          => flash('error'),
            'old'            => $_SESSION['_old_invoice'] ?? [],
            'presetStudentId'=> $studentId,
        ]);

        unset($_SESSION['_old_invoice']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedInvoiceInput();
        $_SESSION['_old_invoice'] = $data;

        $error = $this->validateInvoice($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/invoices/create' . ($data['student_id'] > 0 ? '?student_id=' . $data['student_id'] : ''));
        }

        if (!Invoice::create($this->normalizeInvoiceData($data, true))) {
            flash('error', 'Unable to create invoice.');
            redirect('/invoices/create');
        }

        unset($_SESSION['_old_invoice']);
        flash('success', 'Invoice created successfully.');
        redirect('/invoices');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $invoice = Invoice::find($id);

        if ($invoice === null) {
            flash('error', 'Invoice not found.');
            redirect('/invoices');
        }

        view('invoices.form', [
            'pageTitle'       => 'Edit Invoice — ' . app_config('name'),
            'invoice'         => $invoice,
            'students'        => Student::allForSelect(),
            'suggestedNo'     => $invoice['invoice_no'],
            'activeNav'       => 'invoices',
            'error'           => flash('error'),
            'old'             => $_SESSION['_old_invoice'] ?? [],
            'presetStudentId' => 0,
        ]);

        unset($_SESSION['_old_invoice']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $invoice = Invoice::find($id);

        if ($invoice === null) {
            flash('error', 'Invoice not found.');
            redirect('/invoices');
        }

        $data = $this->validatedInvoiceInput();
        $_SESSION['_old_invoice'] = $data;

        $error = $this->validateInvoice($data, $id, $invoice);
        if ($error !== null) {
            flash('error', $error);
            redirect('/invoices/edit?id=' . $id);
        }

        if (!Invoice::update($id, $this->normalizeInvoiceData($data, false, $invoice))) {
            flash('error', 'Unable to update invoice.');
            redirect('/invoices/edit?id=' . $id);
        }

        if ($invoice['status'] !== 'cancelled' && ($data['status'] ?? '') !== 'cancelled') {
            Invoice::recalculateFromPayments($id);
        }

        unset($_SESSION['_old_invoice']);
        flash('success', 'Invoice updated successfully.');
        redirect('/invoices/show?id=' . $id);
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);

        if (Invoice::find($id) === null) {
            flash('error', 'Invoice not found.');
            redirect('/invoices');
        }

        if (Invoice::hasPayments($id)) {
            flash('error', 'Cannot delete an invoice with recorded payments.');
            redirect('/invoices');
        }

        if (!Invoice::delete($id)) {
            flash('error', 'Unable to delete invoice.');
            redirect('/invoices');
        }

        flash('success', 'Invoice deleted successfully.');
        redirect('/invoices');
    }

    private function validatedInvoiceInput(): array
    {
        return [
            'invoice_no'   => trim($_POST['invoice_no'] ?? ''),
            'student_id'   => (int) ($_POST['student_id'] ?? 0),
            'total_amount' => trim($_POST['total_amount'] ?? ''),
            'status'       => $_POST['status'] ?? 'unpaid',
            'issued_at'    => trim($_POST['issued_at'] ?? ''),
            'due_date'     => trim($_POST['due_date'] ?? ''),
        ];
    }

    private function validateInvoice(array $data, ?int $editId = null, ?array $existing = null): ?string
    {
        if ($data['invoice_no'] === '') {
            return 'Invoice number is required.';
        }

        if (Invoice::invoiceNoExists($data['invoice_no'], $editId)) {
            return 'Invoice number is already in use.';
        }

        if ($data['student_id'] <= 0 || Student::find($data['student_id']) === null) {
            return 'Please select a valid student.';
        }

        if (!is_numeric($data['total_amount']) || (float) $data['total_amount'] < 0) {
            return 'Please enter a valid total amount.';
        }

        if (!in_array($data['status'], ['unpaid', 'partial', 'paid', 'cancelled'], true)) {
            return 'Invalid invoice status.';
        }

        if ($editId !== null && $existing !== null) {
            $paid = (float) $existing['paid_amount'];
            $total = (float) $data['total_amount'];

            if ($total < $paid && $data['status'] !== 'cancelled') {
                return 'Total amount cannot be less than amount already paid (৳' . number_format($paid, 2) . ').';
            }
        }

        return null;
    }

    private function normalizeInvoiceData(array $data, bool $isCreate, ?array $existing = null): array
    {
        $status = $data['status'];

        if ($isCreate) {
            $status = 'unpaid';
        } elseif ($existing !== null && $existing['status'] !== 'cancelled' && $status !== 'cancelled') {
            $status = Invoice::computeStatus((float) $data['total_amount'], (float) $existing['paid_amount']);
        }

        return [
            'invoice_no'   => $data['invoice_no'],
            'student_id'   => $data['student_id'],
            'total_amount' => number_format((float) $data['total_amount'], 2, '.', ''),
            'paid_amount'  => $isCreate ? '0.00' : ($existing['paid_amount'] ?? '0.00'),
            'status'       => $status,
            'issued_at'    => self::normalizeDate($data['issued_at']) ?? date('Y-m-d'),
            'due_date'     => self::normalizeDate($data['due_date']),
        ];
    }

    private static function normalizeDate(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        return date('Y-m-d', strtotime($value));
    }
}
