<div class="page-head">
    <div>
        <h1 class="h2 mb-1">Study planner</h1>
        <p class="text-muted mb-0">Plan sessions, then log how long you really studied. Sessions can't overlap.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/sessions/create')) ?>"><i class="bi bi-plus-lg me-1"></i>Plan a session</a>
</div>

<form class="filter-grid filter-grid-sm" method="get" action="<?= e(url('/sessions')) ?>" role="search">
    <div class="filter-search">
        <label class="visually-hidden" for="q">Search sessions by topic</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control" id="q" name="q" value="<?= e($f['q']) ?>" placeholder="Search by topic">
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
    <div>
        <label class="visually-hidden" for="status">Status</label>
        <select class="form-select" id="status" name="status">
            <option value="">Any status</option>
            <option value="planned"<?= selected($f['status'], 'planned') ?>>Planned</option>
            <option value="completed"<?= selected($f['status'], 'completed') ?>>Completed</option>
        </select>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" type="submit">Apply</button>
        <?php if ($filtered): ?><a class="btn btn-link" href="<?= e(url('/sessions')) ?>">Clear</a><?php endif; ?>
    </div>
</form>

<?php if ($sessions === []): ?>
    <div class="panel"><div class="panel-body empty-state">
        <?php if ($filtered): ?>
            <h2 class="h5">No sessions match these filters</h2>
            <p class="text-muted mb-0"><a href="<?= e(url('/sessions')) ?>">Clear the filters</a> to see everything.</p>
        <?php else: ?>
            <h2 class="h5">No study sessions yet</h2>
            <p class="text-muted mb-3">Block out time for a topic. Completed sessions feed your charts and goals.</p>
            <a class="btn btn-primary" href="<?= e(url('/sessions/create')) ?>">Plan your first session</a>
        <?php endif; ?>
    </div></div>
<?php else: ?>
    <div class="panel">
        <div class="table-responsive">
            <table class="table table-ff align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Session</th>
                        <th scope="col">When</th>
                        <th scope="col" class="d-none d-sm-table-cell">Time</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($sessions as $s):
                    $done    = $s['status'] === 'completed';
                    $planned = (int) round((strtotime($s['end_time']) - strtotime($s['start_time'])) / 60); ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= e($s['topic']) ?></div>
                            <div class="small text-muted"><?= e($s['course_name']) ?></div>
                        </td>
                        <td>
                            <div class="text-nowrap"><?= e(fmt_date($s['start_time'])) ?></div>
                            <div class="small text-muted text-nowrap"><?= e(fmt_time($s['start_time'])) ?> to <?= e(fmt_time($s['end_time'])) ?></div>
                        </td>
                        <td class="d-none d-sm-table-cell">
                            <?php if ($done): ?>
                                <?= e(minutes_label((int) $s['actual_minutes'])) ?>
                                <div class="small text-muted">planned <?= e(minutes_label($planned)) ?></div>
                            <?php else: ?>
                                <?= e(minutes_label($planned)) ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?= $done ? 'badge-status-done' : 'badge-status-pending' ?>"><?= $done ? 'Completed' : 'Planned' ?></span>
                        </td>
                        <td class="text-end text-nowrap">
                            <?php if ($done): ?>
                                <form class="d-inline" method="post" action="<?= e(url('/sessions/' . $s['id'] . '/reopen')) ?>">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-secondary" type="submit">Undo</button>
                                </form>
                            <?php else: ?>
                                <button type="button" class="btn btn-sm btn-primary js-complete"
                                        data-id="<?= (int) $s['id'] ?>" data-minutes="<?= $planned ?>" data-topic="<?= e($s['topic']) ?>">
                                    <i class="bi bi-check2 me-1"></i>Complete
                                </button>
                            <?php endif; ?>
                            <a class="btn btn-sm btn-icon" href="<?= e(url('/sessions/' . $s['id'] . '/edit')) ?>" aria-label="Edit <?= e($s['topic']) ?>"><i class="bi bi-pencil"></i></a>
                            <form class="d-inline" method="post" action="<?= e(url('/sessions/' . $s['id'] . '/delete')) ?>"
                                  data-confirm="Delete the session &quot;<?= e($s['topic']) ?>&quot;? This can't be undone.">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-icon text-danger" type="submit" aria-label="Delete <?= e($s['topic']) ?>"><i class="bi bi-trash"></i></button>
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

<div class="modal fade" id="completeModal" tabindex="-1" aria-labelledby="completeTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" id="completeForm" action="" data-validate novalidate>
            <?= csrf_field() ?>
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="completeTitle">Log this session</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3" id="completeTopic"></p>
                <label for="actual_minutes" class="form-label">Minutes you actually studied</label>
                <input type="number" class="form-control" id="actual_minutes" name="actual_minutes" min="1"
                       max="<?= (int) config('max_session_hours') * 60 ?>" step="1" data-label="Minutes studied" required>
                <div class="invalid-feedback"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Mark completed</button>
            </div>
        </form>
    </div>
</div>
