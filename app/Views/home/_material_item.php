<?php
/** @var array $material */
$href = null;
if (!empty($material['url'])) {
    $href = $material['url'];
} elseif (!empty($material['file_path'])) {
    $href = asset_url($material['file_path']);
}
?>
<div class="public-material-item">
    <span class="public-material-type"><i class="bi bi-file-earmark"></i><?= e(Material::typeLabel($material['type'])) ?></span>
    <span class="public-material-title"><?= e($material['title']) ?></span>
    <?php if ($href !== null): ?>
        <a href="<?= e($href) ?>" class="public-material-link" target="_blank" rel="noopener">Open</a>
    <?php endif; ?>
</div>
