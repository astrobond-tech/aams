<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Courses</h1>
            <p class="text-muted mb-0">Manage training programs and public course listings.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                <?= count($courses) ?> total
            </span>
            <a href="<?= e(base_url('/courses/create')) ?>" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Add Course
            </a>
        </div>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($courses)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-journal-bookmark display-6 d-block mb-3"></i>
                    <p class="mb-0">No courses found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 admin-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Course</th>
                                <th>Category</th>
                                <th>Duration</th>
                                <th>Price</th>
                                <th>Discount</th>
                                <th>Offer</th>
                                <th>Scholarship</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td class="text-muted"><?= (int) $course['id'] ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= e($course['title']) ?></div>
                                        <div class="small text-muted"><?= e($course['code']) ?></div>
                                        <?php if (!empty($course['short_description'])): ?>
                                            <div class="small text-muted text-truncate" style="max-width: 280px;">
                                                <?= e($course['short_description']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($course['category_name'] ?? '—') ?></td>
                                    <td class="small">
                                        <?= !empty($course['duration_hours']) ? (int) $course['duration_hours'] . ' hrs' : '—' ?>
                                    </td>
                                    <td class="fw-semibold">
                                        <?php $salePrice = Course::discountedPrice($course); ?>
                                        <?php if ((float) $course['discount'] > 0): ?>
                                            <span class="text-decoration-line-through text-muted small">৳<?= number_format((float) $course['price'], 2) ?></span><br>
                                            ৳<?= number_format($salePrice, 2) ?>
                                        <?php else: ?>
                                            ৳<?= number_format((float) $course['price'], 2) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small">
                                        <?= (float) $course['discount'] > 0 ? e($course['discount']) . '%' : '—' ?>
                                    </td>
                                    <td class="small" style="max-width:140px;">
                                        <?= !empty($course['offer']) ? e($course['offer']) : '—' ?>
                                    </td>
                                    <td class="small">
                                        <?= (float) $course['scholarship'] > 0 ? '৳' . number_format((float) $course['scholarship'], 2) : '—' ?>
                                    </td>
                                    <td>
                                        <?php if ((int) $course['published'] === 1): ?>
                                            <span class="badge bg-success-subtle text-success">Published</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($course['created_at']) ? e(date('M j, Y', strtotime($course['created_at']))) : '—' ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= e(base_url('/courses/edit?id=' . (int) $course['id'])) ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="<?= e(base_url('/courses/delete')) ?>"
                                              class="d-inline"
                                              onsubmit="return confirm('Delete this course?');">
                                            <input type="hidden" name="id" value="<?= (int) $course['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/admin.php';
