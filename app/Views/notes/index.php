<div class="page-head">
    <div>
        <h1 class="h2 mb-1">Notes and resources</h1>
        <p class="text-muted mb-0">Study notes and useful links, kept under their course.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/notes/create')) ?>"><i class="bi bi-plus-lg me-1"></i>Add note</a>
</div>

<form class="filter-grid filter-grid-sm" method="get" action="<?= e(url('/notes')) ?>" role="search">
    <div class="filter-search">
        <label class="visually-hidden" for="q">Search notes</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control" id="q" name="q" value="<?= e($f['q']) ?>" placeholder="Search titles and notes">
        </div>
    </div>
    <div>
        <label class="visually-hidden" for="course">Course</label>
        <select class="form-select" id="course" name="course">
            <option value="">All courses</option>
            <?php foreach ($courses as $c): ?>
                <option value="<?= (int) $c['id'] ?>"<?= selected($f['course_id'], $c['id']) ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" type="submit">Apply</button>
        <?php if ($filtered): ?><a class="btn btn-link" href="<?= e(url('/notes')) ?>">Clear</a><?php endif; ?>
    </div>
</form>

<?php if ($notes === []): ?>
    <div class="panel"><div class="panel-body empty-state">
        <?php if ($filtered): ?>
            <h2 class="h5">No notes match these filters</h2>
            <p class="text-muted mb-0"><a href="<?= e(url('/notes')) ?>">Clear the filters</a> to see everything.</p>
        <?php else: ?>
            <h2 class="h5">No notes yet</h2>
            <p class="text-muted mb-3">Save a summary, a formula sheet or a link to a good lecture.</p>
            <a class="btn btn-primary" href="<?= e(url('/notes/create')) ?>">Write your first note</a>
        <?php endif; ?>
    </div></div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($notes as $n): ?>
            <div class="col-md-6 col-xl-4">
                <a class="note-card" href="<?= e(url('/notes/' . $n['id'])) ?>">
                    <div class="small text-muted mb-1"><?= e($n['course_name']) ?></div>
                    <h2 class="h6 mb-2"><?= e($n['title']) ?></h2>
                    <p class="note-excerpt mb-3"><?= e(mb_strimwidth(str_replace(["\r", "\n"], ' ', $n['content']), 0, 150, '...')) ?></p>
                    <div class="d-flex justify-content-between small text-muted">
                        <span>Updated <?= e(date('j M Y', strtotime($n['updated_at']))) ?></span>
                        <?php if ($n['resource_url']): ?><span><i class="bi bi-link-45deg"></i> Link</span><?php endif; ?>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <?= partial('pagination', ['pager' => $pager]) ?>
<?php endif; ?>
