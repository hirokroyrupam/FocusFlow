<div class="page-head">
    <div>
        <h1 class="h2 mb-1">Courses</h1>
        <p class="text-muted mb-0">Everything else in FocusFlow is organised by course.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/courses/create')) ?>"><i class="bi bi-plus-lg me-1"></i>Add course</a>
</div>

<form class="filter-bar" method="get" action="<?= e(url('/courses')) ?>" role="search">
    <div class="input-group">
        <input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search by name or code" aria-label="Search courses">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i><span class="visually-hidden">Search</span></button>
    </div>
    <?php if ($q !== ''): ?><a class="btn btn-link" href="<?= e(url('/courses')) ?>">Clear</a><?php endif; ?>
</form>

<?php if ($courses === []): ?>
    <div class="panel"><div class="panel-body empty-state">
        <?php if ($q !== ''): ?>
            <h2 class="h5">No courses match "<?= e($q) ?>"</h2>
            <p class="text-muted mb-0">Check the spelling or <a href="<?= e(url('/courses')) ?>">clear the search</a>.</p>
        <?php else: ?>
            <h2 class="h5">No courses yet</h2>
            <p class="text-muted mb-3">Add the subjects you're taking this semester.</p>
            <a class="btn btn-primary" href="<?= e(url('/courses/create')) ?>">Add your first course</a>
        <?php endif; ?>
    </div></div>
<?php else: ?>
    <div class="panel">
        <div class="table-responsive">
            <table class="table table-ff align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Course</th>
                        <th scope="col" class="d-none d-md-table-cell">Semester</th>
                        <th scope="col">Tasks</th>
                        <th scope="col" class="d-none d-sm-table-cell">Notes</th>
                        <th scope="col" class="d-none d-md-table-cell">Studied</th>
                        <th scope="col" class="text-end"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($courses as $c): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= e($c['name']) ?></div>
                            <?php if ($c['code']): ?><div class="small text-muted"><?= e($c['code']) ?></div><?php endif; ?>
                        </td>
                        <td class="d-none d-md-table-cell"><?= e($c['semester'] ?? '') ?></td>
                        <td>
                            <a href="<?= e(url('/tasks?course=' . $c['id'])) ?>"><?= (int) $c['task_pending'] ?> pending</a>
                            <div class="small text-muted">of <?= (int) $c['task_total'] ?></div>
                        </td>
                        <td class="d-none d-sm-table-cell"><a href="<?= e(url('/notes?course=' . $c['id'])) ?>"><?= (int) $c['note_total'] ?></a></td>
                        <td class="d-none d-md-table-cell"><?= e(minutes_label((int) $c['study_minutes'])) ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-icon" href="<?= e(url('/courses/' . $c['id'] . '/edit')) ?>" aria-label="Edit <?= e($c['name']) ?>"><i class="bi bi-pencil"></i></a>
                            <form class="d-inline" method="post" action="<?= e(url('/courses/' . $c['id'] . '/delete')) ?>"
                                  data-confirm="Delete &quot;<?= e($c['name']) ?>&quot;? Its <?= (int) $c['task_total'] ?> task(s), notes and study sessions will be deleted too. This can't be undone.">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-icon text-danger" type="submit" aria-label="Delete <?= e($c['name']) ?>"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?= partial('pagination', ['pager' => $pager]) ?>
<?php endif; ?>
