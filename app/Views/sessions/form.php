<?php
$editing = $session !== null;
$action  = $editing ? url('/sessions/' . $session['id']) : url('/sessions');
$val     = static fn(string $k, string $d = '') => old($k, $session[$k] ?? $d);
$nextHour = strtotime(date('Y-m-d H:00:00') . ' +1 hour');
$startDefault = $editing ? dt_input($session['start_time']) : date('Y-m-d\TH:i', $nextHour);
$endDefault   = $editing ? dt_input($session['end_time'])   : date('Y-m-d\TH:i', $nextHour + 3600);
?>
<div class="form-wrap">
    <a class="back-link" href="<?= e(url('/sessions')) ?>"><i class="bi bi-arrow-left me-1"></i>Study planner</a>
    <h1 class="h2 mb-4"><?= $editing ? 'Edit study session' : 'Plan a study session' ?></h1>

    <div class="panel"><div class="panel-body p-4">
        <form method="post" action="<?= e($action) ?>" data-validate novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="topic" class="form-label">What will you study?</label>
                <input type="text" class="form-control<?= invalid_class('topic') ?>" id="topic" name="topic" maxlength="150"
                       value="<?= e($val('topic')) ?>" data-label="Topic" placeholder="Chapter 4: trees" required autofocus>
                <div class="invalid-feedback"><?= e(field_error('topic')) ?></div>
            </div>
            <div class="mb-3">
                <label for="course_id" class="form-label">Course</label>
                <select class="form-select<?= invalid_class('course_id') ?>" id="course_id" name="course_id" data-label="Course" required>
                    <option value="">Choose a course</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"<?= selected($val('course_id'), $c['id']) ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= e(field_error('course_id')) ?></div>
            </div>
            <div class="row g-3 mb-2">
                <div class="col-md-6">
                    <label for="start_time" class="form-label">Starts</label>
                    <input type="datetime-local" class="form-control<?= invalid_class('start_time') ?>" id="start_time" name="start_time"
                           value="<?= e($val('start_time', $startDefault)) ?>" data-label="Start time" required>
                    <div class="invalid-feedback"><?= e(field_error('start_time')) ?></div>
                </div>
                <div class="col-md-6">
                    <label for="end_time" class="form-label">Ends</label>
                    <input type="datetime-local" class="form-control<?= invalid_class('end_time') ?>" id="end_time" name="end_time"
                           value="<?= e($val('end_time', $endDefault)) ?>" data-label="End time"
                           data-after="#start_time" data-after-message="End time must be after the start time." required>
                    <div class="invalid-feedback"><?= e(field_error('end_time')) ?></div>
                </div>
            </div>
            <p class="form-text mb-4">Sessions can be back to back, but not overlapping, and each can last up to <?= (int) config('max_session_hours') ?> hours.</p>

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit"><?= $editing ? 'Save changes' : 'Schedule session' ?></button>
                <a class="btn btn-outline-secondary" href="<?= e(url('/sessions')) ?>">Cancel</a>
            </div>
        </form>
    </div></div>
</div>
