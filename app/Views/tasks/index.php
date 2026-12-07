<div class="page-head">
    <div>
        <h1 class="h2 mb-1">Tasks</h1>
        <p class="text-muted mb-0">Assignments, exams and everything with a deadline.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/tasks/create')) ?>"><i class="bi bi-plus-lg me-1"></i>Add task</a>
</div>

<form class="filter-grid" method="get" action="<?= e(url('/tasks')) ?>" role="search">
    <div class="filter-search">
        <label class="visually-hidden" for="q">Search tasks by title</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" class="form-control" id="q" name="q" value="<?= e($f['q']) ?>" placeholder="Search by title">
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
            <option value="pending"<?= selected($f['status'], 'pending') ?>>Pending</option>
            <option value="overdue"<?= selected($f['status'], 'overdue') ?>>Overdue</option>
            <option value="completed"<?= selected($f['status'], 'completed') ?>>Completed</option>
        </select>
    </div>
    <div>
        <label class="visually-hidden" for="priority">Priority</label>
        <select class="form-select" id="priority" name="priority">
            <option value="">Any priority</option>
            <option value="high"<?= selected($f['priority'], 'high') ?>>High</option>
            <option value="medium"<?= selected($f['priority'], 'medium') ?>>Medium</option>
            <option value="low"<?= selected($f['priority'], 'low') ?>>Low</option>
        </select>
    </div>
    <div>
        <label class="visually-hidden" for="type">Type</label>
        <select class="form-select" id="type" name="type">
            <option value="">Any type</option>
            <option value="assignment"<?= selected($f['type'], 'assignment') ?>>Assignment</option>
            <option value="exam"<?= selected($f['type'], 'exam') ?>>Exam</option>
            <option value="other"<?= selected($f['type'], 'other') ?>>Other</option>
        </select>
    </div>
    <div>
        <label class="visually-hidden" for="due">Deadline</label>
        <select class="form-select" id="due" name="due">
            <option value="">Any deadline</option>
            <option value="today"<?= selected($f['due'], 'today') ?>>Due today</option>
            <option value="week"<?= selected($f['due'], 'week') ?>>Next 7 days</option>
            <option value="month"<?= selected($f['due'], 'month') ?>>Next 30 days</option>
        </select>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" type="submit">Apply</button>
        <?php if ($filtered): ?><a class="btn btn-link" href="<?= e(url('/tasks')) ?>">Clear</a><?php endif; ?>
    </div>
</form>

<?php if ($tasks === []): ?>
    <div class="panel"><div class="panel-body empty-state">
        <?php if ($filtered): ?>
            <h2 class="h5">No tasks match these filters</h2>
            <p class="text-muted mb-0"><a href="<?= e(url('/tasks')) ?>">Clear the filters</a> to see everything.</p>
        <?php else: ?>
            <h2 class="h5">No tasks yet</h2>
            <p class="text-muted mb-3">Add your next assignment or exam date and it will show up here and on your dashboard.</p>
            <a class="btn btn-primary" href="<?= e(url('/tasks/create')) ?>">Add your first task</a>
        <?php endif; ?>
    </div></div>
<?php else: ?>
    <div class="panel">
        <div class="table-responsive">
            <table class="table table-ff align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="col-check"><span class="visually-hidden">Done</span></th>
                        <th scope="col">Task</th>
                        <th scope="col" class="d-none d-md-table-cell">Course</th>
                        <th scope="col">Priority</th>
                        <th scope="col">Deadline</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($tasks as $t):
                    $done    = (int) $t['is_completed'] === 1;
                    $overdue = !$done && $t['deadline'] < $now; ?>
                    <tr class="task-row<?= $done ? ' is-done' : '' ?>" data-task-id="<?= (int) $t['id'] ?>" data-deadline="<?= e($t['deadline']) ?>">
                        <td class="col-check">
                            <form method="post" action="<?= e(url('/tasks/' . $t['id'] . '/toggle')) ?>" class="js-toggle" data-task-id="<?= (int) $t['id'] ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-check-task" aria-label="<?= $done ? 'Mark as not done' : 'Mark as done' ?>: <?= e($t['title']) ?>">
                                    <i class="bi <?= $done ? 'bi-check-circle-fill' : 'bi-circle' ?>"></i>
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="task-title fw-semibold"><i class="bi <?= e(type_icon($t['type'])) ?> me-1 text-muted"></i><?= e($t['title']) ?></div>
                            <div class="small text-muted d-md-none"><?= e($t['course_name']) ?></div>
                        </td>
                        <td class="d-none d-md-table-cell"><?= e($t['course_name']) ?></td>
                        <td><span class="badge <?= e(priority_class($t['priority'])) ?>"><?= e(ucfirst($t['priority'])) ?></span></td>
                        <td>
                            <div class="text-nowrap"><?= e(fmt_dt($t['deadline'])) ?></div>
                            <?php if (!$done): ?><div class="small text-muted"><?= e(relative_time($t['deadline'], $now)) ?></div><?php endif; ?>
                        </td>
                        <td>
                            <?php if ($done): ?><span class="badge js-status badge-status-done">Done</span>
                            <?php elseif ($overdue): ?><span class="badge js-status badge-status-overdue">Overdue</span>
                            <?php else: ?><span class="badge js-status badge-status-pending">Pending</span><?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-icon" href="<?= e(url('/tasks/' . $t['id'] . '/edit')) ?>" aria-label="Edit <?= e($t['title']) ?>"><i class="bi bi-pencil"></i></a>
                            <form class="d-inline" method="post" action="<?= e(url('/tasks/' . $t['id'] . '/delete')) ?>"
                                  data-confirm="Delete &quot;<?= e($t['title']) ?>&quot;? This can't be undone.">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-icon text-danger" type="submit" aria-label="Delete <?= e($t['title']) ?>"><i class="bi bi-trash"></i></button>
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
