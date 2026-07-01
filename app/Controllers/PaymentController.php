<?php

class PaymentController
{
    public function index(): void
    {
        require_auth();

        $status = $_GET['status'] ?? '';
        $studentId = (int) ($_GET['student_id'] ?? 0);
        $invoiceId = (int) ($_GET['invoice_id'] ?? 0);
        $allowed = Payment::statuses();

        if ($status !== '' && !in_array($status, $allowed, true)) {
            $status = '';
        }

        view('payments.index', [
            'pageTitle' => 'Payments — ' . app_config('name'),
            'payments'  => Payment::allAdmin(
                $status !== '' ? $status : null,
                $studentId > 0 ? $studentId : null,
                $invoiceId > 0 ? $invoiceId : null
            ),
            'counts'    => Payment::statusCounts(),
            'students'  => Student::allForSelect(),
            'filter'    => $status,
            'studentId' => $studentId,
            'invoiceId' => $invoiceId,
            'activeNav' => 'payments',
            'success'   => flash('success'),
            'error'     => flash('error'),
        ]);
    }

    public function createForm(): void
    {
        require_auth();

        $studentId = (int) ($_GET['student_id'] ?? 0);
        $invoiceId = (int) ($_GET['invoice_id'] ?? 0);
        $invoice = $invoiceId > 0 ? Invoice::find($invoiceId) : null;

        if ($invoice !== null) {
            $studentId = (int) $invoice['student_id'];
        }

        view('payments.form', [
            'pageTitle'       => 'Record Payment — ' . app_config('name'),
            'payment'         => null,
            'students'        => Student::allForSelect(),
            'enrollments'     => Enrollment::allForSelect(),
            'invoices'        => $studentId > 0 ? Invoice::openForStudent($studentId) : [],
            'activeNav'       => 'payments',
            'error'           => flash('error'),
            'old'             => $_SESSION['_old_payment'] ?? [],
            'presetStudentId' => $studentId,
            'presetInvoiceId' => $invoiceId,
            'presetInvoice'   => $invoice,
        ]);

        unset($_SESSION['_old_payment']);
    }

    public function store(): void
    {
        require_auth();

        $data = $this->validatedPaymentInput();
        $_SESSION['_old_payment'] = $data;

        if ($data['invoice_id'] > 0 && $data['student_id'] <= 0) {
            $invoice = Invoice::find($data['invoice_id']);
            if ($invoice !== null) {
                $data['student_id'] = (int) $invoice['student_id'];
            }
        }

        $error = $this->validatePayment($data);
        if ($error !== null) {
            flash('error', $error);
            redirect($this->createRedirectUrl($data));
        }

        if (!Payment::create($this->normalizePaymentData($data))) {
            flash('error', 'Unable to record payment.');
            redirect($this->createRedirectUrl($data));
        }

        unset($_SESSION['_old_payment']);
        flash('success', 'Payment recorded successfully.');

        if ((int) ($data['invoice_id'] ?? 0) > 0) {
            redirect('/invoices/show?id=' . (int) $data['invoice_id']);
        }

        redirect('/payments');
    }

    public function editForm(): void
    {
        require_auth();

        $id = (int) ($_GET['id'] ?? 0);
        $payment = Payment::find($id);

        if ($payment === null) {
            flash('error', 'Payment not found.');
            redirect('/payments');
        }

        $studentId = (int) ($payment['student_id'] ?? 0);

        view('payments.form', [
            'pageTitle'       => 'Edit Payment — ' . app_config('name'),
            'payment'         => $payment,
            'students'        => Student::allForSelect(),
            'enrollments'     => Enrollment::allForSelect(),
            'invoices'        => $studentId > 0 ? Invoice::openForStudent($studentId) : [],
            'activeNav'       => 'payments',
            'error'           => flash('error'),
            'old'             => $_SESSION['_old_payment'] ?? [],
            'presetStudentId' => 0,
            'presetInvoiceId' => 0,
            'presetInvoice'   => null,
        ]);

        unset($_SESSION['_old_payment']);
    }

    public function update(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $payment = Payment::find($id);

        if ($payment === null) {
            flash('error', 'Payment not found.');
            redirect('/payments');
        }

        $data = $this->validatedPaymentInput();
        $_SESSION['_old_payment'] = $data;

        $error = $this->validatePayment($data, $id);
        if ($error !== null) {
            flash('error', $error);
            redirect('/payments/edit?id=' . $id);
        }

        if (!Payment::update($id, $this->normalizePaymentData($data))) {
            flash('error', 'Unable to update payment.');
            redirect('/payments/edit?id=' . $id);
        }

        unset($_SESSION['_old_payment']);
        flash('success', 'Payment updated successfully.');

        if ((int) ($data['invoice_id'] ?? 0) > 0) {
            redirect('/invoices/show?id=' . (int) $data['invoice_id']);
        }

        redirect('/payments');
    }

    public function destroy(): void
    {
        require_auth();

        $id = (int) ($_POST['id'] ?? 0);
        $returnUrl = $_POST['return_url'] ?? '/payments';
        $payment = Payment::find($id);

        if ($payment === null) {
            flash('error', 'Payment not found.');
            redirect($returnUrl);
        }

        if (!Payment::delete($id)) {
            flash('error', 'Unable to delete payment.');
            redirect($returnUrl);
        }

        flash('success', 'Payment deleted successfully.');
        redirect($returnUrl);
    }

    public function quickStore(): void
    {
        require_auth();

        $invoiceId = (int) ($_POST['invoice_id'] ?? 0);
        $invoice = Invoice::find($invoiceId);

        if ($invoice === null) {
            flash('error', 'Invoice not found.');
            redirect('/invoices');
        }

        if ($invoice['status'] === 'cancelled') {
            flash('error', 'Cannot record payment on a cancelled invoice.');
            redirect('/invoices/show?id=' . $invoiceId);
        }

        $data = [
            'student_id'            => (int) $invoice['student_id'],
            'enrollment_id'         => (int) ($_POST['enrollment_id'] ?? 0),
            'invoice_id'            => $invoiceId,
            'amount'                => trim($_POST['amount'] ?? ''),
            'method'                => $_POST['method'] ?? 'cash',
            'transaction_reference' => trim($_POST['transaction_reference'] ?? ''),
            'paid_at'               => trim($_POST['paid_at'] ?? ''),
            'status'                => $_POST['status'] ?? 'completed',
        ];

        $error = $this->validatePayment($data);
        if ($error !== null) {
            flash('error', $error);
            redirect('/invoices/show?id=' . $invoiceId);
        }

        if (!Payment::create($this->normalizePaymentData($data))) {
            flash('error', 'Unable to record payment.');
            redirect('/invoices/show?id=' . $invoiceId);
        }

        flash('success', 'Payment recorded on invoice.');
        redirect('/invoices/show?id=' . $invoiceId);
    }

    private function validatedPaymentInput(): array
    {
        return [
            'student_id'            => (int) ($_POST['student_id'] ?? 0),
            'enrollment_id'         => (int) ($_POST['enrollment_id'] ?? 0),
            'invoice_id'            => (int) ($_POST['invoice_id'] ?? 0),
            'amount'                => trim($_POST['amount'] ?? ''),
            'method'                => $_POST['method'] ?? 'cash',
            'transaction_reference' => trim($_POST['transaction_reference'] ?? ''),
            'paid_at'               => trim($_POST['paid_at'] ?? ''),
            'status'                => $_POST['status'] ?? 'completed',
        ];
    }

    private function validatePayment(array $data, ?int $editId = null): ?string
    {
        if (!is_numeric($data['amount']) || (float) $data['amount'] <= 0) {
            return 'Payment amount must be greater than zero.';
        }

        if (!in_array($data['method'], Payment::methods(), true)) {
            return 'Invalid payment method.';
        }

        if (!in_array($data['status'], Payment::statuses(), true)) {
            return 'Invalid payment status.';
        }

        if ($data['student_id'] > 0 && Student::find($data['student_id']) === null) {
            return 'Selected student is invalid.';
        }

        if ($data['enrollment_id'] > 0 && Enrollment::find($data['enrollment_id']) === null) {
            return 'Selected enrollment is invalid.';
        }

        if ($data['invoice_id'] > 0) {
            $invoice = Invoice::find($data['invoice_id']);

            if ($invoice === null) {
                return 'Selected invoice is invalid.';
            }

            if ($invoice['status'] === 'cancelled') {
                return 'Cannot apply payment to a cancelled invoice.';
            }

            if ($data['student_id'] > 0 && (int) $invoice['student_id'] !== $data['student_id']) {
                return 'Invoice does not belong to the selected student.';
            }

            if ($data['status'] === 'completed') {
                $due = (float) $invoice['total_amount'] - (float) $invoice['paid_amount'];

                if ($editId !== null) {
                    $existing = Payment::find($editId);
                    if ($existing !== null
                        && (int) ($existing['invoice_id'] ?? 0) === $data['invoice_id']
                        && $existing['status'] === 'completed') {
                        $due += (float) $existing['amount'];
                    }
                }

                if ((float) $data['amount'] > $due + 0.001) {
                    return 'Payment exceeds invoice due amount (৳' . number_format(max(0, $due), 2) . ').';
                }
            }
        }

        return null;
    }

    private function normalizePaymentData(array $data): array
    {
        $paidAt = $data['paid_at'] !== ''
            ? date('Y-m-d H:i:s', strtotime(str_replace('T', ' ', $data['paid_at'])))
            : date('Y-m-d H:i:s');

        return [
            'student_id'            => $data['student_id'] > 0 ? $data['student_id'] : null,
            'enrollment_id'         => $data['enrollment_id'] > 0 ? $data['enrollment_id'] : null,
            'invoice_id'            => $data['invoice_id'] > 0 ? $data['invoice_id'] : null,
            'amount'                => number_format((float) $data['amount'], 2, '.', ''),
            'method'                => $data['method'],
            'transaction_reference' => $data['transaction_reference'] !== '' ? $data['transaction_reference'] : null,
            'paid_at'               => $paidAt,
            'status'                => $data['status'],
        ];
    }

    private function createRedirectUrl(array $data): string
    {
        $url = '/payments/create';
        $params = [];

        if ((int) ($data['student_id'] ?? 0) > 0) {
            $params[] = 'student_id=' . (int) $data['student_id'];
        }
        if ((int) ($data['invoice_id'] ?? 0) > 0) {
            $params[] = 'invoice_id=' . (int) $data['invoice_id'];
        }

        return $url . ($params !== [] ? '?' . implode('&', $params) : '');
    }
}
