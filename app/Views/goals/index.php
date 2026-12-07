<div class="page-head">
    <div>
        <h1 class="h2 mb-1">Study goals</h1>
        <p class="text-muted mb-0">Progress comes from your completed study sessions. Nothing to update by hand.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('/goals/create')) ?>"><i class="bi bi-plus-lg me-1"></i>Set a goal</a>
</div>

<?php if ($goals === []): ?>
    <div class="panel"><div class="panel-body empty-state">
        <h2 class="h5">No goals yet</h2>
        <p class="text-muted mb-3">Try "10 hours this week". Log sessions in the planner and the bar fills itself.</p>
        <a class="btn btn-primary" href="<?= e(url('/goals/create')) ?>">Set your first goal</a>
    </div></div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($goals as $g):
            $studied = (int) $g['studied_minutes'];
            $target  = (float) $g['target_hours'] * 60;
            $pct     = min(100, (int) round($studied / max(1, $target) * 100));
            $ended   = $g['period_end'] < $today;
            $achieved = (int) $g['is_achieved'] === 1; ?>
            <div class="col-lg-6">
                <div class="panel h-100"><div class="panel-body">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <h2 class="h5 mb-0"><?= e($g['title']) ?></h2>
                        <?php if ($achieved): ?><span class="badge badge-status-done">Achieved</span>
                        <?php elseif ($ended): ?><span class="badge badge-status-overdue">Missed</span>
                        <?php else: ?><span class="badge badge-status-pending">In progress</span><?php endif; ?>
                    </div>
                    <div class="small text-muted mb-3"><?= e(fmt_date($g['period_start'])) ?> to <?= e(fmt_date($g['period_end'])) ?></div>

                    <div class="d-flex justify-content-between mb-1">
                        <span class="fs-4 goal-figure"><?= e(round($studied / 60, 1)) ?> <span class="text-muted fs-6">of <?= e(fmt_hours($g['target_hours'])) ?> hours</span></span>
                        <span class="text-muted align-self-end"><?= $pct ?>%</span>
                    </div>
                    <div class="progress progress-ff mb-3" role="progressbar" aria-label="<?= e($g['title']) ?> progress"
                         aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: <?= $pct ?>%"></div>
                    </div>

                    <div class="text-end">
                        <a class="btn btn-sm btn-icon" href="<?= e(url('/goals/' . $g['id'] . '/edit')) ?>" aria-label="Edit <?= e($g['title']) ?>"><i class="bi bi-pencil"></i></a>
                        <form class="d-inline" method="post" action="<?= e(url('/goals/' . $g['id'] . '/delete')) ?>"
                              data-confirm="Delete the goal &quot;<?= e($g['title']) ?>&quot;? Your study sessions are not affected.">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-icon text-danger" type="submit" aria-label="Delete <?= e($g['title']) ?>"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div></div>
            </div>
        <?php endforeach; ?>
    </div>
    <?= partial('pagination', ['pager' => $pager]) ?>
<?php endif; ?>
