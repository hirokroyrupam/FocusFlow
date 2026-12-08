<?php
use App\Core\Auth;

$firstName = explode(' ', Auth::name())[0];
$weekHours = round($weekMinutes / 60, 1);
?>
<div class="page-head">
    <div>
        <h1 class="h2 mb-1">Hi, <?= e($firstName) ?></h1>
        <p class="text-muted mb-0"><?= e(date('l, j F Y')) ?></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="<?= e(url('/tasks/create')) ?>"><i class="bi bi-plus-lg me-1"></i>Add task</a>
        <a class="btn btn-outline-secondary" href="<?= e(url('/sessions/create')) ?>"><i class="bi bi-calendar-plus me-1"></i>Plan study time</a>
    </div>
</div>

<?php if ($courseCount === 0): ?>
    <div class="panel mb-4">
        <div class="panel-body empty-state">
            <h2 class="h5">Start with a course</h2>
            <p class="text-muted mb-3">Tasks, study sessions and notes all belong to a course. Add your first one and the dashboard fills in.</p>
            <a class="btn btn-primary" href="<?= e(url('/courses/create')) ?>">Add your first course</a>
        </div>
    </div>
<?php endif; ?>

<!-- Reminders -->
<section id="reminders" class="panel mb-4" aria-labelledby="remindersTitle">
    <div class="panel-body">
        <h2 class="h5 mb-3" id="remindersTitle"><i class="bi bi-bell me-2"></i>Reminders</h2>
        <?php if ($reminders === []): ?>
            <p class="text-muted mb-0">Nothing is overdue or due in the next <?= (int) config('reminder_hours') ?> hours. Nice.</p>
        <?php else: ?>
            <ul class="list-unstyled mb-0 reminder-list">
                <?php foreach ($reminders as $t):
                    $isOverdue = $t['deadline'] < $now; ?>
                    <li class="reminder<?= $isOverdue ? ' is-overdue' : '' ?>">
                        <i class="bi <?= e(type_icon($t['type'])) ?>"></i>
                        <div class="flex-grow-1">
                            <a class="fw-semibold text-reset" href="<?= e(url('/tasks/' . $t['id'] . '/edit')) ?>"><?= e($t['title']) ?></a>
                            <?php if ($t['type'] === 'exam'): ?><span class="badge text-bg-dark ms-1">Exam</span><?php endif; ?>
                            <div class="small text-muted"><?= e($t['course_name']) ?></div>
                        </div>
                        <div class="text-end small">
                            <div class="fw-semibold"><?= $isOverdue ? 'Overdue' : 'Due ' . e(relative_time($t['deadline'], $now)) ?></div>
                            <div class="text-muted"><?= e(fmt_dt($t['deadline'])) ?></div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</section>

<!-- Numbers -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat"><div class="stat-label">Pending</div><div class="stat-value"><?= (int) $stats['pending'] ?></div></div></div>
    <div class="col-6 col-lg-3"><div class="stat stat-hot"><div class="stat-label">Overdue</div><div class="stat-value"><?= (int) $stats['overdue'] ?></div></div></div>
    <div class="col-6 col-lg-3"><div class="stat"><div class="stat-label">Completed</div><div class="stat-value"><?= (int) $stats['completed'] ?></div></div></div>
    <div class="col-6 col-lg-3"><div class="stat"><div class="stat-label">Studied this week</div><div class="stat-value"><?= e($weekHours) ?><span class="stat-unit"> h</span></div></div></div>
</div>

<!-- Charts, loaded with Fetch -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-body">
                <h2 class="h5">Study hours, last 7 days</h2>
                <div class="chart-box" data-chart="study">
                    <div class="chart-loading"><div class="spinner-border spinner-border-sm" role="status"></div> Loading chart</div>
                    <canvas id="studyChart" aria-label="Bar chart of study hours per day" role="img"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-body">
                <h2 class="h5">Task progress</h2>
                <div class="chart-box" data-chart="tasks">
                    <div class="chart-loading"><div class="spinner-border spinner-border-sm" role="status"></div> Loading chart</div>
                    <canvas id="taskChart" aria-label="Doughnut chart of completed, pending and overdue tasks" role="img"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Next deadlines</h2>
                    <a href="<?= e(url('/tasks?status=pending')) ?>" class="small">All tasks</a>
                </div>
                <?php if ($upcoming === []): ?>
                    <p class="text-muted mb-0">No upcoming deadlines. <a href="<?= e(url('/tasks/create')) ?>">Add a task</a>.</p>
                <?php else: ?>
                    <ul class="list-unstyled mb-0 mini-list">
                        <?php foreach ($upcoming as $t): ?>
                            <li>
                                <div>
                                    <a class="fw-semibold text-reset" href="<?= e(url('/tasks/' . $t['id'] . '/edit')) ?>"><?= e($t['title']) ?></a>
                                    <div class="small text-muted"><?= e($t['course_name']) ?></div>
                                </div>
                                <div class="text-end small">
                                    <span class="badge <?= e(priority_class($t['priority'])) ?>"><?= e(ucfirst($t['priority'])) ?></span>
                                    <div class="text-muted mt-1"><?= e(fmt_dt($t['deadline'])) ?></div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="panel mb-3">
            <div class="panel-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Coming up to study</h2>
                    <a href="<?= e(url('/sessions')) ?>" class="small">Planner</a>
                </div>
                <?php if ($sessions === []): ?>
                    <p class="text-muted mb-0">No sessions planned. <a href="<?= e(url('/sessions/create')) ?>">Schedule one</a>.</p>
                <?php else: ?>
                    <ul class="list-unstyled mb-0 mini-list">
                        <?php foreach ($sessions as $s): ?>
                            <li>
                                <div>
                                    <div class="fw-semibold"><?= e($s['topic']) ?></div>
                                    <div class="small text-muted"><?= e($s['course_name']) ?></div>
                                </div>
                                <div class="text-end small text-muted">
                                    <?= e(fmt_dt($s['start_time'])) ?><br>to <?= e(fmt_time($s['end_time'])) ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="panel">
            <div class="panel-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Goals</h2>
                    <a href="<?= e(url('/goals')) ?>" class="small">All goals</a>
                </div>
                <?php if ($goals === []): ?>
                    <p class="text-muted mb-0">No active goals. <a href="<?= e(url('/goals/create')) ?>">Set one</a>.</p>
                <?php else: ?>
                    <?php foreach ($goals as $g):
                        $studied = (int) $g['studied_minutes'];
                        $pct     = min(100, (int) round($studied / max(1, $g['target_hours'] * 60) * 100)); ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold"><?= e($g['title']) ?><?php if ($g['is_achieved']): ?> <span class="badge badge-status-done">Achieved</span><?php endif; ?></span>
                                <span class="text-muted"><?= e(round($studied / 60, 1)) ?> of <?= e(fmt_hours($g["target_hours"])) ?> h</span>
                            </div>
                            <div class="progress progress-ff" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: <?= $pct ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
