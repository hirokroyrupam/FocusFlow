<?php
$editing = $task !== null;
$action  = $editing ? url('/tasks/' . $task['id']) : url('/tasks');
$val     = static fn(string $k, string $d = '') => old($k, $task[$k] ?? $d);
$deadlineDefault = $editing ? dt_input($task['deadline']) : date('Y-m-d\T23:59', strtotime('+1 day'));
?>
<div class="form-wrap">
    <a class="back-link" href="<?= e(url('/tasks')) ?>"><i class="bi bi-arrow-left me-1"></i>Tasks</a>
    <h1 class="h2 mb-4"><?= $editing ? 'Edit task' : 'Add a task' ?></h1>

    <div class="panel"><div class="panel-body p-4">
        <form method="post" action="<?= e($action) ?>" data-validate novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control<?= invalid_class('title') ?>" id="title" name="title" maxlength="150"
                       value="<?= e($val('title')) ?>" data-label="Title" placeholder="Linked list assignment" required autofocus>
                <div class="invalid-feedback"><?= e(field_error('title')) ?></div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="course_id" class="form-label">Course</label>
                    <select class="form-select<?= invalid_class('course_id') ?>" id="course_id" name="course_id" data-label="Course" required>
                        <option value="">Choose a course</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"<?= selected($val('course_id'), $c['id']) ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= e(field_error('course_id')) ?></div>
                </div>
                <div class="col-md-6">
                    <label for="deadline" class="form-label">Deadline</label>
                    <input type="datetime-local" class="form-control<?= invalid_class('deadline') ?>" id="deadline" name="deadline"
                           value="<?= e($val('deadline', $deadlineDefault)) ?>" data-label="Deadline" required>
                    <div class="invalid-feedback"><?= e(field_error('deadline')) ?></div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="type" class="form-label">Type</label>
                    <select class="form-select<?= invalid_class('type') ?>" id="type" name="type" data-label="Type" required>
                        <?php foreach (['assignment' => 'Assignment', 'exam' => 'Exam', 'other' => 'Other'] as $k => $label): ?>
                            <option value="<?= $k ?>"<?= selected($val('type', 'assignment'), $k) ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= e(field_error('type')) ?></div>
                </div>
                <div class="col-md-6">
                    <label for="priority" class="form-label">Priority</label>
                    <select class="form-select<?= invalid_class('priority') ?>" id="priority" name="priority" data-label="Priority" required>
                        <?php foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $k => $label): ?>
                            <option value="<?= $k ?>"<?= selected($val('priority', 'medium'), $k) ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= e(field_error('priority')) ?></div>
                </div>
            </div>

            <div class="mb-4">
                <label for="description" class="form-label">Description <span class="text-muted">(optional)</span></label>
                <textarea class="form-control<?= invalid_class('description') ?>" id="description" name="description" rows="4"
                          maxlength="2000" data-label="Description"><?= e($val('description')) ?></textarea>
                <div class="invalid-feedback"><?= e(field_error('description')) ?></div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit"><?= $editing ? 'Save changes' : 'Add task' ?></button>
                <a class="btn btn-outline-secondary" href="<?= e(url('/tasks')) ?>">Cancel</a>
            </div>
        </form>
    </div></div>
</div>
