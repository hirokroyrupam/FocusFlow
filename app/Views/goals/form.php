<?php
$editing = $goal !== null;
$action  = $editing ? url('/goals/' . $goal['id']) : url('/goals');
$val     = static function (string $k) use ($goal, $defaults) {
    $fallback = $goal[$k] ?? $defaults[$k] ?? '';
    if ($k === 'target_hours' && $fallback !== '') {
        $fallback = fmt_hours($fallback);
    }
    return old($k, $fallback);
};
?>
<div class="form-wrap">
    <a class="back-link" href="<?= e(url('/goals')) ?>"><i class="bi bi-arrow-left me-1"></i>Goals</a>
    <h1 class="h2 mb-4"><?= $editing ? 'Edit goal' : 'Set a study goal' ?></h1>

    <div class="panel"><div class="panel-body p-4">
        <form method="post" action="<?= e($action) ?>" data-validate novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="title" class="form-label">Goal name</label>
                <input type="text" class="form-control<?= invalid_class('title') ?>" id="title" name="title" maxlength="120"
                       value="<?= e($val('title')) ?>" data-label="Goal name" required autofocus>
                <div class="invalid-feedback"><?= e(field_error('title')) ?></div>
            </div>
            <div class="mb-3">
                <label for="target_hours" class="form-label">Target (hours of study)</label>
                <input type="number" class="form-control<?= invalid_class('target_hours') ?>" id="target_hours" name="target_hours"
                       min="0.25" max="1000" step="0.25" value="<?= e($val('target_hours')) ?>" data-label="Target hours" required>
                <div class="invalid-feedback"><?= e(field_error('target_hours')) ?></div>
            </div>
            <div class="row g-3 mb-2">
                <div class="col-md-6">
                    <label for="period_start" class="form-label">From</label>
                    <input type="date" class="form-control<?= invalid_class('period_start') ?>" id="period_start" name="period_start"
                           value="<?= e($val('period_start')) ?>" data-label="Start date" required>
                    <div class="invalid-feedback"><?= e(field_error('period_start')) ?></div>
                </div>
                <div class="col-md-6">
                    <label for="period_end" class="form-label">To (included)</label>
                    <input type="date" class="form-control<?= invalid_class('period_end') ?>" id="period_end" name="period_end"
                           value="<?= e($val('period_end')) ?>" data-label="End date"
                           data-after="#period_start" data-after-allow-equal data-after-message="The end date must be on or after the start date." required>
                    <div class="invalid-feedback"><?= e(field_error('period_end')) ?></div>
                </div>
            </div>
            <p class="form-text mb-4">Only completed study sessions that start inside this period count toward the goal.</p>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit"><?= $editing ? 'Save changes' : 'Create goal' ?></button>
                <a class="btn btn-outline-secondary" href="<?= e(url('/goals')) ?>">Cancel</a>
            </div>
        </form>
    </div></div>
</div>
