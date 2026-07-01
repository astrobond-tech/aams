<?php
$imageUrl = Course::slideImageUrl($course);
$placeholderHue = ((int) $course['id'] * 53) % 360;
$hasDiscount = (float) ($course['discount'] ?? 0) > 0;
$totalMaterials = count($courseMaterials);
foreach ($lessons as $lesson) {
    $totalMaterials += count($lessonMaterials[(int) $lesson['id']] ?? []);
}
?>

<?php ob_start(); ?>

<section class="course-detail-hero">
    <div class="container">
        <a href="<?= e(base_url('/#courses')) ?>" class="course-detail-back">
            <i class="bi bi-arrow-left me-1"></i>Back to courses
        </a>
        <div class="row g-4 align-items-center">
            <div class="col-lg-7">
                <?php if (!empty($course['category_name'])): ?>
                    <span class="course-detail-category"><?= e($course['category_name']) ?></span>
                <?php endif; ?>
                <h1 class="course-detail-title"><?= e($course['title']) ?></h1>
                <p class="course-detail-code mb-3"><i class="bi bi-tag me-1"></i><?= e($course['code']) ?></p>
                <?php if (!empty($course['short_description'])): ?>
                    <p class="course-detail-lead"><?= e($course['short_description']) ?></p>
                <?php endif; ?>

                <div class="course-detail-stats">
                    <?php if (!empty($course['duration_hours'])): ?>
                        <span><i class="bi bi-clock"></i><?= (int) $course['duration_hours'] ?> hours</span>
                    <?php endif; ?>
                    <span><i class="bi bi-book"></i><?= count($lessons) ?> lessons</span>
                    <span><i class="bi bi-folder2"></i><?= $totalMaterials ?> materials</span>
                </div>

                <div class="course-detail-price mt-4">
                    <?php if ($hasDiscount): ?>
                        <span class="course-detail-price-old">৳<?= number_format((float) $course['price'], 2) ?></span>
                        <strong class="course-detail-price-now">৳<?= number_format($salePrice, 2) ?></strong>
                        <span class="badge bg-danger-subtle text-danger"><?= e(rtrim(rtrim($course['discount'], '0'), '.')) ?>% off</span>
                    <?php else: ?>
                        <strong class="course-detail-price-now">৳<?= number_format((float) $course['price'], 2) ?></strong>
                    <?php endif; ?>
                    <?php if (!empty($course['offer'])): ?>
                        <span class="badge bg-warning-subtle text-warning-emphasis ms-2"><?= e($course['offer']) ?></span>
                    <?php endif; ?>
                </div>
                <?php if ((float) ($course['scholarship'] ?? 0) > 0): ?>
                    <p class="course-detail-scholarship mt-2 mb-0">
                        <i class="bi bi-award me-1"></i>Scholarship available up to ৳<?= number_format((float) $course['scholarship'], 2) ?>
                    </p>
                <?php endif; ?>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="<?= e(base_url('/#enroll')) ?>" class="btn btn-accent">Enroll Now</a>
                    <a href="<?= e(base_url('/#apply')) ?>?course=<?= (int) $course['id'] ?>" class="btn btn-outline-light">Apply for Admission</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="course-detail-image-wrap">
                    <?php if ($imageUrl !== ''): ?>
                        <img src="<?= e($imageUrl) ?>" alt="<?= e($course['title']) ?>" class="course-detail-image">
                    <?php else: ?>
                        <div class="course-detail-image course-detail-image--placeholder" style="--slide-hue: <?= (int) $placeholderHue ?>"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <?php if (!empty($course['full_description'])): ?>
                    <div class="course-detail-block mb-5">
                        <h2 class="course-detail-heading">About This Course</h2>
                        <div class="course-detail-text"><?= nl2br(e($course['full_description'])) ?></div>
                    </div>
                <?php endif; ?>

                <div class="course-detail-block">
                    <h2 class="course-detail-heading">Curriculum &amp; Lessons</h2>
                    <?php if (empty($lessons)): ?>
                        <div class="empty-state py-4">
                            <i class="bi bi-book d-block"></i>
                            <p class="mb-0 small">Lesson plan will be published soon.</p>
                        </div>
                    <?php else: ?>
                        <div class="accordion course-lesson-accordion" id="courseLessons">
                            <?php foreach ($lessons as $i => $lesson): ?>
                                <?php
                                $lessonId = (int) $lesson['id'];
                                $materials = $lessonMaterials[$lessonId] ?? [];
                                $collapseId = 'lesson-' . $lessonId;
                                ?>
                                <div class="accordion-item course-lesson-item">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button <?= $i > 0 ? 'collapsed' : '' ?>" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#<?= e($collapseId) ?>"
                                                aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                                            <span class="lesson-order"><?= e($lesson['order_index'] ?? ($i + 1)) ?></span>
                                            <span class="lesson-title"><?= e($lesson['title']) ?></span>
                                            <span class="lesson-meta-badge"><?= count($materials) ?> materials</span>
                                        </button>
                                    </h3>
                                    <div id="<?= e($collapseId) ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>"
                                         data-bs-parent="#courseLessons">
                                        <div class="accordion-body">
                                            <?php if (!empty($lesson['description'])): ?>
                                                <p class="text-muted small mb-3"><?= e($lesson['description']) ?></p>
                                            <?php endif; ?>
                                            <?php if (empty($materials)): ?>
                                                <p class="text-muted small mb-0">No materials listed for this lesson yet.</p>
                                            <?php else: ?>
                                                <div class="public-material-list">
                                                    <?php foreach ($materials as $material): ?>
                                                        <?php require __DIR__ . '/_material_item.php'; ?>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($courseMaterials)): ?>
                    <div class="course-detail-block mt-5">
                        <h2 class="course-detail-heading">General Course Materials</h2>
                        <div class="public-material-list">
                            <?php foreach ($courseMaterials as $material): ?>
                                <?php require __DIR__ . '/_material_item.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-4">
                <div class="course-detail-sidebar">
                    <h3 class="h6 fw-bold mb-3">Open Batches</h3>
                    <?php if (empty($openBatches)): ?>
                        <p class="text-muted small mb-0">No batches open for enrollment right now. <a href="<?= e(base_url('/#apply')) ?>">Apply for admission</a> instead.</p>
                    <?php else: ?>
                        <?php foreach ($openBatches as $batch): ?>
                            <?php
                            $seatsLeft = $batch['capacity']
                                ? max(0, (int) $batch['capacity'] - (int) $batch['enrollment_count'])
                                : null;
                            ?>
                            <div class="course-batch-card">
                                <div class="fw-semibold"><?= e($batch['title']) ?></div>
                                <div class="small text-muted mb-2"><?= e($batch['batch_code']) ?></div>
                                <?php if (!empty($batch['start_date'])): ?>
                                    <div class="small mb-1"><i class="bi bi-calendar me-1"></i><?= e(date('M j, Y', strtotime($batch['start_date']))) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($batch['branch_name'])): ?>
                                    <div class="small mb-2"><i class="bi bi-geo-alt me-1"></i><?= e($batch['branch_name']) ?></div>
                                <?php endif; ?>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="small text-primary fw-medium">
                                        <?= $seatsLeft !== null ? $seatsLeft . ' seats left' : 'Open enrollment' ?>
                                    </span>
                                    <a href="<?= e(base_url('/#enroll')) ?>" class="btn btn-accent btn-sm">Enroll</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/public.php';
