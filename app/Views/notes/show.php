<div class="form-wrap form-wrap-wide">
    <a class="back-link" href="<?= e(url('/notes')) ?>"><i class="bi bi-arrow-left me-1"></i>Notes</a>

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <div class="small text-muted"><?= e($note['course_name']) ?></div>
            <h1 class="h2 mb-1"><?= e($note['title']) ?></h1>
            <div class="small text-muted">Updated <?= e(fmt_dt($note['updated_at'])) ?></div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="<?= e(url('/notes/' . $note['id'] . '/edit')) ?>"><i class="bi bi-pencil me-1"></i>Edit</a>
            <form method="post" action="<?= e(url('/notes/' . $note['id'] . '/delete')) ?>"
                  data-confirm="Delete the note &quot;<?= e($note['title']) ?>&quot;? This can't be undone.">
                <?= csrf_field() ?>
                <button class="btn btn-outline-danger" type="submit"><i class="bi bi-trash me-1"></i>Delete</button>
            </form>
        </div>
    </div>

    <div class="panel"><div class="panel-body p-4">
        <?php if ($note['resource_url']): ?>
            <p class="mb-3"><i class="bi bi-link-45deg me-1"></i>
                <a href="<?= e($note['resource_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($note['resource_url']) ?></a>
            </p>
        <?php endif; ?>
        <?php if (!empty($note['attachment_path'])): ?>
            <div class="attachment-card mb-3">
                <i class="bi bi-paperclip me-2"></i>
                <strong><?= e($note['attachment_name']) ?></strong>
                <span class="text-muted small ms-2"><?= e(number_format(((int) $note['attachment_size']) / 1048576, 2)) ?> MB</span>
                <a class="btn btn-sm btn-outline-secondary ms-2" href="<?= e(url('/notes/' . $note['id'] . '/attachment')) ?>"><i class="bi bi-download me-1"></i>Download</a>
            </div>
        <?php endif; ?>
        <div class="note-body"><?= nl2br(e($note['content'])) ?></div>
    </div></div>
</div>
