<?php
$isEdit = !empty($trainer);
$formAction = $isEdit ? base_url('/trainers/update') : base_url('/trainers');
$pageHeading = $isEdit ? 'Edit Trainer' : 'Create Trainer';
$pageSub = $isEdit ? 'Update trainer profile and linked user account.' : 'Add a new trainer profile.';
$backUrl = base_url('/trainers');

$userId = (int) ($old['user_id'] ?? ($trainer['user_id'] ?? 0));
$bio = $old['bio'] ?? ($trainer['bio'] ?? '');
$specialties = $old['specialties'] ?? ($trainer['specialties'] ?? '');
$hiredAt = $old['hired_at'] ?? ($trainer['hired_at'] ?? '');

if ($isEdit && $userId > 0) {
    $linkedUser = ['id' => $userId, 'username' => $trainer['username'] ?? '', 'first_name' => $trainer['first_name'] ?? '', 'last_name' => $trainer['last_name'] ?? ''];
    $userInList = false;
    foreach ($users as $u) {
        if ((int) $u['id'] === $userId) {
            $userInList = true;
            break;
        }
    }
    if (!$userInList) {
        array_unshift($users, $linkedUser);
    }
}
?>

<?php ob_start(); ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><?= e($pageHeading) ?></h1>
            <p class="text-muted mb-0"><?= e($pageSub) ?></p>
        </div>
        <a href="<?= e($backUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Trainers
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="<?= e($formAction) ?>" enctype="multipart/form-data">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= (int) $trainer['id'] ?>">
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="photo" class="form-label fw-medium">Profile Photo</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">Shown on the home page. JPG, PNG, or WebP — max 3MB.</div>
                        <?php if ($isEdit && Trainer::photoUrl($trainer) !== ''): ?>
                            <div class="mt-2">
                                <img src="<?= e(Trainer::photoUrl($trainer)) ?>" alt="Current profile photo"
                                     class="rounded-circle border" style="width:80px;height:80px;object-fit:cover;">
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label for="user_id" class="form-label fw-medium">Linked User Account</label>
                        <select class="form-select" id="user_id" name="user_id">
                            <option value="">No linked user</option>
                            <?php foreach ($users as $user): ?>
                                <?php
                                $label = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
                                $label = $label !== '' ? $label . ' (@' . $user['username'] . ')' : $user['username'];
                                ?>
                                <option value="<?= (int) $user['id'] ?>"
                                    <?= $userId === (int) $user['id'] ? 'selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Link an existing system user for login and contact details.</div>
                    </div>
                    <div class="col-md-6">
                        <label for="hired_at" class="form-label fw-medium">Hire Date</label>
                        <input type="date" class="form-control" id="hired_at" name="hired_at"
                               value="<?= e($hiredAt) ?>">
                    </div>
                    <div class="col-12">
                        <label for="specialties" class="form-label fw-medium">Specialties</label>
                        <input type="text" class="form-control" id="specialties" name="specialties"
                               value="<?= e($specialties) ?>"
                               placeholder="e.g. Web Development, PHP, Laravel">
                    </div>
                    <div class="col-12">
                        <label for="bio" class="form-label fw-medium">Bio</label>
                        <textarea class="form-control" id="bio" name="bio" rows="4"
                                  placeholder="Trainer background and experience"><?= e($bio) ?></textarea>
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Trainer' : 'Create Trainer' ?>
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
