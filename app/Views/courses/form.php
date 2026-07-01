<?php
$isEdit = !empty($course);
$formAction = $isEdit ? base_url('/courses/update') : base_url('/courses');
$pageHeading = $isEdit ? 'Edit Course' : 'Create Course';
$pageSub = $isEdit ? 'Update course details and publishing status.' : 'Add a new training course.';
$backUrl = base_url('/courses');

$categoryId = (int) ($old['category_id'] ?? ($course['category_id'] ?? 0));
$title = $old['title'] ?? ($course['title'] ?? '');
$code = $old['code'] ?? ($course['code'] ?? '');
$shortDescription = $old['short_description'] ?? ($course['short_description'] ?? '');
$fullDescription = $old['full_description'] ?? ($course['full_description'] ?? '');
$durationHours = $old['duration_hours'] ?? ($course['duration_hours'] ?? '');
$price = $old['price'] ?? ($course['price'] ?? '0.00');
$discount = $old['discount'] ?? ($course['discount'] ?? '0.00');
$offer = $old['offer'] ?? ($course['offer'] ?? '');
$scholarship = $old['scholarship'] ?? ($course['scholarship'] ?? '0.00');
$published = isset($old['published']) ? (int) $old['published'] : (int) ($course['published'] ?? 0);
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0"><?= e($pageSub) ?></p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Courses
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>" enctype="multipart/form-data">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $course['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="title" class="form-label fw-medium">Course Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title"
                               value="<?= e($title) ?>" required autofocus>
                    </div>
                    <div class="col-md-4">
                        <label for="code" class="form-label fw-medium">Course Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="code" name="code"
                               value="<?= e($code) ?>" required maxlength="100"
                               placeholder="e.g. WEB-101">
                    </div>

                    <div class="col-md-6">
                        <label for="image" class="form-label fw-medium">Course Slide Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">Used on the home page slider. JPG, PNG, or WebP — max 3MB.</div>
                        <?php if ($isEdit && !empty($course['image_path'])): ?>
                            <div class="mt-2">
                                <img src="<?= e(Course::slideImageUrl($course)) ?>" alt="Current course image"
                                     class="rounded-3 border" style="max-height:120px;object-fit:cover;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="category_id" class="form-label fw-medium">Category</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option value="">No category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int) $category['id'] ?>"
                                    <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                                    <?= e($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="duration_hours" class="form-label fw-medium">Duration (hours)</label>
                        <input type="number" class="form-control" id="duration_hours" name="duration_hours"
                               value="<?= e((string) $durationHours) ?>" min="0" step="1">
                    </div>
                    <div class="col-md-4">
                        <label for="price" class="form-label fw-medium">Price (৳)</label>
                        <input type="number" class="form-control" id="price" name="price"
                               value="<?= e((string) $price) ?>" min="0" step="0.01">
                    </div>

                    <div class="col-12"><hr class="my-1"><h6 class="fw-semibold text-muted mb-0">Promotions &amp; Pricing</h6></div>

                    <div class="col-md-4">
                        <label for="discount" class="form-label fw-medium">Discount (%)</label>
                        <input type="number" class="form-control" id="discount" name="discount"
                               value="<?= e((string) $discount) ?>" min="0" max="100" step="0.01"
                               placeholder="e.g. 15">
                        <div class="form-text">Percentage off the listed price (0–100).</div>
                    </div>
                    <div class="col-md-4">
                        <label for="scholarship" class="form-label fw-medium">Scholarship (৳)</label>
                        <input type="number" class="form-control" id="scholarship" name="scholarship"
                               value="<?= e((string) $scholarship) ?>" min="0" step="0.01"
                               placeholder="e.g. 5000">
                        <div class="form-text">Maximum scholarship amount available.</div>
                    </div>
                    <div class="col-md-4">
                        <label for="offer" class="form-label fw-medium">Offer Label</label>
                        <input type="text" class="form-control" id="offer" name="offer"
                               value="<?= e($offer) ?>" maxlength="255"
                               placeholder="e.g. Summer Sale — 20% off">
                    </div>

                    <div class="col-12">
                        <label for="short_description" class="form-label fw-medium">Short Description</label>
                        <textarea class="form-control" id="short_description" name="short_description" rows="2"
                                  placeholder="Brief summary shown on the public home page"><?= e($shortDescription) ?></textarea>
                    </div>
                    <div class="col-12">
                        <label for="full_description" class="form-label fw-medium">Full Description</label>
                        <textarea class="form-control" id="full_description" name="full_description" rows="4"
                                  placeholder="Detailed course information"><?= e($fullDescription) ?></textarea>
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="published" name="published"
                                   value="1" <?= $published === 1 ? 'checked' : '' ?>>
                            <label class="form-check-label fw-medium" for="published">
                                Publish on public website
                            </label>
                        </div>
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Course' : 'Create Course' ?>
                        </button>
                        <a href="<?= e($backUrl) ?>" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
