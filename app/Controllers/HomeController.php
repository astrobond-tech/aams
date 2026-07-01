<?php

class HomeController
{
    public function index(): void
    {
        $courses = Course::published(6);
        $branches = Branch::all();
        $trainers = Trainer::forHomepage();
        $courseOptions = Course::allForSelect();
        $openBatches = Batch::openForEnrollment();

        view('home.index', [
            'pageTitle'     => app_config('name') . ' — Home',
            'courses'       => $courses,
            'branches'      => $branches,
            'trainers'      => $trainers,
            'courseOptions' => $courseOptions,
            'openBatches'   => $openBatches,
            'success'       => flash('success'),
            'error'         => flash('error'),
            'enrollSuccess' => flash('enroll_success'),
            'enrollError'   => flash('enroll_error'),
            'enrollOld'     => $_SESSION['_old_enroll'] ?? [],
        ]);

        unset($_SESSION['_old_enroll']);
    }

    public function apply(): void
    {
        $name = trim($_POST['student_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $courseId = (int) ($_POST['course_id'] ?? 0);
        $branchId = (int) ($_POST['preferred_branch_id'] ?? 0);

        if ($name === '') {
            flash('error', 'Please enter your full name.');
            redirect('/#apply');
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
            redirect('/#apply');
        }

        $saved = AdmissionApplication::create([
            'student_name'        => $name,
            'email'               => $email,
            'phone'               => $phone,
            'course_id'           => $courseId > 0 ? $courseId : null,
            'preferred_branch_id' => $branchId > 0 ? $branchId : null,
        ]);

        if ($saved) {
            flash('success', 'Your application has been submitted. We will contact you soon.');
        } else {
            flash('error', 'Unable to submit your application. Please try again.');
        }

        redirect('/#apply');
    }

    public function enroll(): void
    {
        $name = trim($_POST['student_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $batchId = (int) ($_POST['batch_id'] ?? 0);

        $_SESSION['_old_enroll'] = [
            'student_name' => $name,
            'email'        => $email,
            'phone'        => $phone,
            'batch_id'     => $batchId,
        ];

        if ($name === '') {
            flash('enroll_error', 'Please enter your full name.');
            redirect('/#enroll');
        }

        if ($batchId <= 0) {
            flash('enroll_error', 'Please select a batch.');
            redirect('/#enroll');
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('enroll_error', 'Please enter a valid email address.');
            redirect('/#enroll');
        }

        $batch = Batch::findPublic($batchId);

        if ($batch === null) {
            flash('enroll_error', 'Selected batch is not available for enrollment.');
            redirect('/#enroll');
        }

        if (!Enrollment::batchHasCapacity($batchId)) {
            flash('enroll_error', 'This batch is full. Please choose another batch.');
            redirect('/#enroll');
        }

        $student = $email !== '' ? Student::findByEmail($email) : null;

        if ($student !== null) {
            if (Enrollment::activeExists((int) $student['id'], $batchId)) {
                flash('enroll_error', 'You are already enrolled in this batch.');
                redirect('/#enroll');
            }

            $saved = Enrollment::create([
                'student_id'  => (int) $student['id'],
                'batch_id'    => $batchId,
                'enrolled_at' => date('Y-m-d H:i:s'),
                'status'      => 'enrolled',
                'final_grade' => null,
            ]);

            if ($saved) {
                unset($_SESSION['_old_enroll']);
                flash('enroll_success', 'You have been enrolled in "' . $batch['title'] . '" successfully.');
            } else {
                flash('enroll_error', 'Unable to complete enrollment. Please try again.');
            }

            redirect('/#enroll');
        }

        $documents = json_encode([
            'type'               => 'batch_enrollment_request',
            'requested_batch_id' => $batchId,
            'batch_title'        => $batch['title'],
            'batch_code'         => $batch['batch_code'],
        ]);

        $saved = AdmissionApplication::create([
            'student_name'        => $name,
            'email'               => $email,
            'phone'               => $phone,
            'course_id'           => (int) $batch['course_id'],
            'preferred_branch_id' => $batch['branch_id'] ? (int) $batch['branch_id'] : null,
            'documents'           => $documents,
        ]);

        unset($_SESSION['_old_enroll']);

        if ($saved) {
            flash('enroll_success', 'Enrollment request submitted for "' . $batch['title'] . '". We will confirm your seat soon.');
        } else {
            flash('enroll_error', 'Unable to submit enrollment request. Please try again.');
        }

        redirect('/#enroll');
    }

    public function courseShow(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $course = Course::findPublished($id);

        if ($course === null) {
            flash('error', 'Course not found or not available.');
            redirect('/');
        }

        $lessons = Lesson::forPublicCourse($id);
        $lessonMaterials = [];

        foreach ($lessons as $lesson) {
            $lessonMaterials[(int) $lesson['id']] = Material::forLesson((int) $lesson['id']);
        }

        view('home.course', [
            'pageTitle'       => $course['title'] . ' — ' . app_config('name'),
            'course'          => $course,
            'lessons'         => $lessons,
            'lessonMaterials' => $lessonMaterials,
            'courseMaterials' => Material::courseLevel($id),
            'openBatches'     => Batch::openForCourse($id),
            'salePrice'       => Course::discountedPrice($course),
            'branches'        => Branch::all(),
        ]);
    }
}
