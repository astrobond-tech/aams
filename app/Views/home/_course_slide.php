<?php
/** @var array $course */
$variant = $variant ?? 'hero';
$imageUrl = Course::slideImageUrl($course);
$placeholderHue = ((int) ($course['id'] ?? 0) * 53) % 360;
?>
<a href="<?= e(base_url('/course/show?id=' . (int) $course['id'])) ?>" class="course-slide-image-link course-slide-image-link--<?= e($variant) ?>" aria-label="<?= e($course['title']) ?>">
    <?php if ($imageUrl !== ''): ?>
        <img src="<?= e($imageUrl) ?>" alt="<?= e($course['title']) ?>" class="course-slide-image" loading="lazy">
    <?php else: ?>
        <div class="course-slide-image course-slide-image--placeholder" style="--slide-hue: <?= (int) $placeholderHue ?>"></div>
    <?php endif; ?>
</a>
