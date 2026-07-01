<?php ob_start(); ?>

<section class="hero-section">
    <div class="container position-relative">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6">
                <span class="hero-badge"><i class="bi bi-stars me-1"></i> Admissions Open <?= date('Y') ?></span>
                <h1 class="hero-title">Build Skills That Move Your Career Forward</h1>
                <p class="hero-lead">
                    Explore professional courses, join expert-led batches, and start your learning journey with <?= e(app_config('name')) ?>.
                </p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="#courses" class="btn btn-accent btn-lg px-4">Browse Courses</a>
                    <a href="#enroll" class="btn btn-outline-light btn-lg px-4">Enroll Now</a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <strong><?= count($courses) ?></strong>
                        <span>Published Courses</span>
                    </div>
                    <div class="hero-stat">
                        <strong><?= count($openBatches) ?></strong>
                        <span>Open Batches</span>
                    </div>
                    <div class="hero-stat">
                        <strong><?= count($branches) ?></strong>
                        <span>Branch Locations</span>
                    </div>
                    <div class="hero-stat">
                        <strong><?= count($trainers) ?></strong>
                        <span>Expert Trainers</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <?php if (empty($courses)): ?>
                    <div class="hero-course-panel hero-course-panel--empty">
                        <div class="hero-course-empty">
                            <i class="bi bi-images"></i>
                            <p class="mb-0">Course images will appear here once published.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="hero-course-panel">
                        <div class="mini-slider hero-image-slider" id="heroCourseSlider" data-autoplay="5000">
                            <div class="mini-slider-viewport">
                                <div class="mini-slider-track">
                                    <?php foreach ($courses as $course): ?>
                                        <div class="mini-slider-slide">
                                            <?php $variant = 'hero'; require __DIR__ . '/_course_slide.php'; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="hero-slider-controls hero-slider-controls--overlay" data-slider="heroCourseSlider">
                                <button type="button" class="slider-btn slider-btn-prev" aria-label="Previous course"><i class="bi bi-chevron-left"></i></button>
                                <button type="button" class="slider-btn slider-btn-next" aria-label="Next course"><i class="bi bi-chevron-right"></i></button>
                            </div>
                            <div class="mini-slider-dots hero-image-dots" role="tablist" aria-label="Course slides"></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-journal-check"></i></div>
                    <h5 class="fw-semibold">Structured Courses</h5>
                    <p class="text-muted mb-0 small">Curriculum designed with lessons, materials, assignments, and exams for complete mastery.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-people"></i></div>
                    <h5 class="fw-semibold">Expert Trainers</h5>
                    <p class="text-muted mb-0 small">Learn from experienced trainers in scheduled batches with attendance tracking and support.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-award"></i></div>
                    <h5 class="fw-semibold">Certification Ready</h5>
                    <p class="text-muted mb-0 small">Track progress through enrollments, grades, and assessments on your path to completion.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="courses" class="py-5 bg-white">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h2 class="section-heading mb-1">Our Courses</h2>
                <p class="section-sub mb-0 text-start">Browse published programs and find the right fit for your goals.</p>
            </div>
            <?php if (!empty($courses)): ?>
            <div class="course-carousel-controls" data-slider="courseCarousel">
                <button type="button" class="slider-btn slider-btn-outline slider-btn-prev" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>
                <button type="button" class="slider-btn slider-btn-outline slider-btn-next" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
            </div>
            <?php endif; ?>
        </div>

        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <i class="bi bi-collection d-block"></i>
                <h5 class="fw-semibold text-dark">No courses published yet</h5>
                <p class="mb-0 small">Courses will appear here once they are published in the system.</p>
            </div>
        <?php else: ?>
            <div class="course-carousel mini-slider" id="courseCarousel" data-per-view="3" data-gap="20">
                <div class="mini-slider-viewport">
                    <div class="mini-slider-track">
                        <?php foreach ($courses as $course): ?>
                            <div class="mini-slider-slide course-carousel-slide">
                                <?php $variant = 'carousel'; require __DIR__ . '/_course_slide.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="mini-slider-dots course-carousel-dots mt-3" role="tablist" aria-label="Course carousel"></div>
            </div>
        <?php endif; ?>
    </div>
</section>

<section id="trainers" class="py-5">
    <div class="container">
        <div class="text-center mb-2">
            <h2 class="section-heading">Our Trainers</h2>
            <p class="section-sub">Learn from experienced professionals guiding our batches and courses.</p>
        </div>

        <?php if (empty($trainers)): ?>
            <div class="empty-state">
                <i class="bi bi-person-workspace d-block"></i>
                <h5 class="fw-semibold text-dark">No trainers listed yet</h5>
                <p class="mb-0 small">Trainer profiles will appear here once added in the system.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($trainers as $trainer): ?>
                    <?php
                    $specialtyList = array_filter(array_map('trim', explode(',', $trainer['specialties'] ?? '')));
                    $photoUrl = Trainer::photoUrl($trainer);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="trainer-card">
                            <div class="trainer-card-top">
                                <div class="trainer-avatar" aria-hidden="true">
                                    <?php if ($photoUrl !== ''): ?>
                                        <img src="<?= e($photoUrl) ?>" alt="<?= e(Trainer::displayName($trainer)) ?>" class="trainer-avatar-img">
                                    <?php else: ?>
                                        <?= e(Trainer::initials($trainer)) ?>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h5 class="trainer-name mb-1"><?= e(Trainer::displayName($trainer)) ?></h5>
                                    <?php if ((int) ($trainer['batch_count'] ?? 0) > 0): ?>
                                        <span class="trainer-batch-badge">
                                            <i class="bi bi-collection me-1"></i><?= (int) $trainer['batch_count'] ?> batch(es)
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if (!empty($specialtyList)): ?>
                                <div class="trainer-specialties">
                                    <?php foreach (array_slice($specialtyList, 0, 4) as $specialty): ?>
                                        <span class="trainer-specialty-tag"><?= e($specialty) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($trainer['bio'])): ?>
                                <p class="trainer-bio"><?= e($trainer['bio']) ?></p>
                            <?php else: ?>
                                <p class="trainer-bio text-muted">Experienced instructor supporting learners across our programs.</p>
                            <?php endif; ?>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section id="enroll" class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-2">
            <h2 class="section-heading">Enroll in a Batch</h2>
            <p class="section-sub">Join an upcoming or running batch and start learning right away.</p>
        </div>

        <div class="row g-4 mb-5">
            <?php if (empty($openBatches)): ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-calendar-x d-block"></i>
                        <h5 class="fw-semibold text-dark">No batches open for enrollment</h5>
                        <p class="mb-0 small">Check back soon or submit a general application below.</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($openBatches as $batch): ?>
                    <?php
                    $seatsLeft = $batch['capacity']
                        ? max(0, (int) $batch['capacity'] - (int) $batch['enrollment_count'])
                        : null;
                    $scheduleText = Batch::scheduleToText($batch['schedule'] ?? null);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="open-batch-card">
                            <div class="open-batch-header">
                                <span class="batch-status-badge"><?= e(ucfirst($batch['status'])) ?></span>
                                <h5 class="fw-bold mt-2 mb-1"><?= e($batch['title']) ?></h5>
                                <div class="small opacity-75"><?= e($batch['batch_code']) ?></div>
                            </div>
                            <div class="open-batch-body">
                                <p class="small text-muted mb-2"><?= e($batch['course_title']) ?> (<?= e($batch['course_code']) ?>)</p>
                                <?php if (!empty($batch['branch_name'])): ?>
                                    <p class="small mb-1"><i class="bi bi-geo-alt me-1"></i><?= e($batch['branch_name']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($batch['start_date'])): ?>
                                    <p class="small mb-1"><i class="bi bi-calendar me-1"></i>
                                        <?= e(date('M j, Y', strtotime($batch['start_date']))) ?>
                                        <?php if (!empty($batch['end_date'])): ?>
                                            – <?= e(date('M j, Y', strtotime($batch['end_date']))) ?>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>
                                <?php if ($scheduleText !== ''): ?>
                                    <p class="small mb-1"><i class="bi bi-clock me-1"></i><?= e($scheduleText) ?></p>
                                <?php endif; ?>
                                <p class="small mb-2"><i class="bi bi-person me-1"></i><?= e(Batch::trainerDisplayName($batch)) ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
                                    <?php if ($seatsLeft !== null): ?>
                                        <span class="small fw-medium text-primary"><?= $seatsLeft ?> seat(s) left</span>
                                    <?php else: ?>
                                        <span class="small text-muted">Open enrollment</span>
                                    <?php endif; ?>
                                    <a href="#enroll-form" class="btn btn-accent btn-sm"
                                       onclick="document.getElementById('batch_id').value='<?= (int) $batch['id'] ?>'; return true;">
                                        Select
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="row justify-content-center" id="enroll-form">
            <div class="col-lg-8">
                <?php if (!empty($enrollError)): ?>
                    <div class="alert alert-danger"><?= e($enrollError) ?></div>
                <?php endif; ?>
                <?php if (!empty($enrollSuccess)): ?>
                    <div class="alert alert-success"><?= e($enrollSuccess) ?></div>
                <?php endif; ?>

                <div class="apply-card">
                    <h5 class="fw-semibold mb-3">Batch Enrollment Form</h5>
                    <p class="text-muted small mb-4">
                        Existing students with a registered email are enrolled instantly. New applicants will receive a confirmation request.
                    </p>
                    <form method="POST" action="<?= e(base_url('/enroll')) ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="enroll_name" class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="enroll_name" name="student_name"
                                       value="<?= e($enrollOld['student_name'] ?? '') ?>" required placeholder="Your full name">
                            </div>
                            <div class="col-md-6">
                                <label for="enroll_phone" class="form-label fw-medium">Phone</label>
                                <input type="tel" class="form-control form-control-lg" id="enroll_phone" name="phone"
                                       value="<?= e($enrollOld['phone'] ?? '') ?>" placeholder="01XXXXXXXXX">
                            </div>
                            <div class="col-12">
                                <label for="enroll_email" class="form-label fw-medium">Email</label>
                                <input type="email" class="form-control form-control-lg" id="enroll_email" name="email"
                                       value="<?= e($enrollOld['email'] ?? '') ?>" placeholder="you@example.com">
                                <div class="form-text">Use your registered student email for instant enrollment.</div>
                            </div>
                            <div class="col-12">
                                <label for="batch_id" class="form-label fw-medium">Select Batch <span class="text-danger">*</span></label>
                                <select class="form-select form-select-lg" id="batch_id" name="batch_id" required>
                                    <option value="">Choose a batch</option>
                                    <?php foreach ($openBatches as $batch): ?>
                                        <option value="<?= (int) $batch['id'] ?>"
                                            <?= (int) ($enrollOld['batch_id'] ?? 0) === (int) $batch['id'] ? 'selected' : '' ?>>
                                            <?= e($batch['title']) ?> — <?= e($batch['course_title']) ?>
                                            (<?= e($batch['batch_code']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 text-center pt-2">
                                <button type="submit" class="btn btn-accent btn-lg px-5">
                                    <i class="bi bi-person-check me-2"></i>Enroll Now
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="branches" class="py-5">
    <div class="container">
        <div class="text-center mb-2">
            <h2 class="section-heading">Our Branches</h2>
            <p class="section-sub">Visit us at a location near you.</p>
        </div>

        <?php if (empty($branches)): ?>
            <div class="empty-state">
                <i class="bi bi-building d-block"></i>
                <h5 class="fw-semibold text-dark">No branches listed yet</h5>
                <p class="mb-0 small">Branch information will be displayed once configured.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($branches as $branch): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="branch-card">
                            <span class="branch-code"><?= e($branch['code']) ?></span>
                            <h5 class="fw-semibold mb-2"><?= e($branch['name']) ?></h5>
                            <?php if (!empty($branch['address'])): ?>
                                <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i><?= e($branch['address']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($branch['phone'])): ?>
                                <p class="text-muted small mb-1"><i class="bi bi-telephone me-1"></i><?= e($branch['phone']) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($branch['email'])): ?>
                                <p class="text-muted small mb-0"><i class="bi bi-envelope me-1"></i><?= e($branch['email']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section id="apply" class="apply-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h2 class="section-heading">Apply for Admission</h2>
                    <p class="section-sub mb-0">Submit your details and our team will get in touch with you.</p>
                </div>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?= e($success) ?></div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <div class="apply-card">
                    <form method="POST" action="<?= e(base_url('/apply')) ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="student_name" class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg" id="student_name" name="student_name" required placeholder="Your full name">
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-medium">Phone</label>
                                <input type="tel" class="form-control form-control-lg" id="phone" name="phone" placeholder="01XXXXXXXXX">
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label fw-medium">Email</label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="you@example.com">
                            </div>
                            <div class="col-md-6">
                                <label for="course_id" class="form-label fw-medium">Preferred Course</label>
                                <select class="form-select form-select-lg" id="course_id" name="course_id">
                                    <option value="">Select a course</option>
                                    <?php foreach ($courseOptions as $option): ?>
                                        <option value="<?= (int) $option['id'] ?>"><?= e($option['title']) ?> (<?= e($option['code']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="preferred_branch_id" class="form-label fw-medium">Preferred Branch</label>
                                <select class="form-select form-select-lg" id="preferred_branch_id" name="preferred_branch_id">
                                    <option value="">Select a branch</option>
                                    <?php foreach ($branches as $branch): ?>
                                        <option value="<?= (int) $branch['id'] ?>"><?= e($branch['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 text-center pt-2">
                                <button type="submit" class="btn btn-accent btn-lg px-5">
                                    <i class="bi bi-send me-2"></i>Submit Application
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php';
