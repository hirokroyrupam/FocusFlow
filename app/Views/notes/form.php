<?php
$editing = $note !== null;
$action  = $editing ? url('/notes/' . $note['id']) : url('/notes');
$val     = static fn(string $k, string $d = '') => old($k, $note[$k] ?? $d);
?>
<div class="form-wrap form-wrap-wide">
    <a class="back-link" href="<?= e(url('/notes')) ?>"><i class="bi bi-arrow-left me-1"></i>Notes</a>
    <h1 class="h2 mb-4"><?= $editing ? 'Edit note' : 'Add a note' ?></h1>

    <div class="panel"><div class="panel-body p-4">
        <form method="post" action="<?= e($action) ?>" enctype="multipart/form-data" data-validate novalidate>
            <?= csrf_field() ?>
            <div class="row g-3 mb-3">
                <div class="col-md-7">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control<?= invalid_class('title') ?>" id="title" name="title" maxlength="150"
                           value="<?= e($val('title')) ?>" data-label="Title" required autofocus>
                    <div class="invalid-feedback"><?= e(field_error('title')) ?></div>
                </div>
                <div class="col-md-5">
                    <label for="course_id" class="form-label">Course</label>
                    <select class="form-select<?= invalid_class('course_id') ?>" id="course_id" name="course_id" data-label="Course" required>
                        <option value="">Choose a course</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"<?= selected($val('course_id'), $c['id']) ?>><?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= e(field_error('course_id')) ?></div>
                </div>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Note</label>
                <textarea class="form-control<?= invalid_class('content') ?>" id="content" name="content" rows="10"
                          maxlength="10000" data-label="Note" required><?= e($val('content')) ?></textarea>
                <div class="invalid-feedback"><?= e(field_error('content')) ?></div>
            </div>
            <div class="mb-4">
                <label for="resource_url" class="form-label">Resource link <span class="text-muted">(optional)</span></label>
                <input type="url" class="form-control<?= invalid_class('resource_url') ?>" id="resource_url" name="resource_url"
                       maxlength="500" value="<?= e($val('resource_url')) ?>" data-label="Link" placeholder="https://">
                <div class="invalid-feedback"><?= e(field_error('resource_url')) ?></div>
            </div>
            <div class="mb-4">
                <label for="attachment" class="form-label">Attach a local file <span class="text-muted">(optional, max 10 MB)</span></label>
                <input type="file" class="form-control" id="attachment" name="attachment" accept=".pdf,.txt,.md,.csv,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.png,.jpg,.jpeg,.gif,.webp">
                <?php if ($editing && !empty($note['attachment_name'])): ?>
                    <div class="form-text">Current file: <?= e($note['attachment_name']) ?>. Choose a new file to replace it.</div>
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit"><?= $editing ? 'Save changes' : 'Save note' ?></button>
                <a class="btn btn-outline-secondary" href="<?= e(url($editing ? '/notes/' . $note['id'] : '/notes')) ?>">Cancel</a>
            </div>
        </form>
    </div></div>
</div>
