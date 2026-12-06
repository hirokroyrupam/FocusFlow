<?php
$editing = $course !== null;
$action  = $editing ? url('/courses/' . $course['id']) : url('/courses');
$val     = static fn(string $k) => old($k, $course[$k] ?? '');
?>
<div class="form-wrap">
    <a class="back-link" href="<?= e(url('/courses')) ?>"><i class="bi bi-arrow-left me-1"></i>Courses</a>
    <h1 class="h2 mb-4"><?= $editing ? 'Edit course' : 'Add a course' ?></h1>

    <div class="panel"><div class="panel-body p-4">
        <form method="post" action="<?= e($action) ?>" data-validate novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="name" class="form-label">Course name</label>
                <input type="text" class="form-control<?= invalid_class('name') ?>" id="name" name="name" maxlength="100"
                       value="<?= e($val('name')) ?>" data-label="Course name" required autofocus>
                <div class="invalid-feedback"><?= e(field_error('name')) ?></div>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <label for="code" class="form-label">Course code <span class="text-muted">(optional)</span></label>
                    <input type="text" class="form-control<?= invalid_class('code') ?>" id="code" name="code" maxlength="20"
                           value="<?= e($val('code')) ?>" data-label="Course code" placeholder="CSE 201">
                    <div class="invalid-feedback"><?= e(field_error('code')) ?></div>
                </div>
                <div class="col-sm-6">
                    <label for="semester" class="form-label">Semester <span class="text-muted">(optional)</span></label>
                    <input type="text" class="form-control<?= invalid_class('semester') ?>" id="semester" name="semester" maxlength="50"
                           value="<?= e($val('semester')) ?>" data-label="Semester" placeholder="Fall 2026">
                    <div class="invalid-feedback"><?= e(field_error('semester')) ?></div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit"><?= $editing ? 'Save changes' : 'Add course' ?></button>
                <a class="btn btn-outline-secondary" href="<?= e(url('/courses')) ?>">Cancel</a>
            </div>
        </form>
    </div></div>
</div>
