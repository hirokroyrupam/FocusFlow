<?php
use App\Core\Auth;
?>
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1 class="hero-title">Know what's due, what to study, and whether it's working.</h1>
                <p class="lead text-muted my-4">
                    FocusFlow keeps your courses, assignments, exam dates and study sessions in one private place,
                    then shows how many hours you actually put in.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <?php if (Auth::check()): ?>
                        <a class="btn btn-primary btn-lg" href="<?= e(url('/dashboard')) ?>">Open your dashboard</a>
                    <?php else: ?>
                        <a class="btn btn-primary btn-lg" href="<?= e(url('/signup')) ?>">Create a free account</a>
                        <a class="btn btn-outline-secondary btn-lg" href="<?= e(url('/login')) ?>">Log in</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="notebook" aria-hidden="true">
                    <div class="notebook-title">This week</div>
                    <ul class="notebook-list">
                        <li><span class="nb-check done"><i class="bi bi-check2"></i></span><span class="nb-text done">Big-O worksheet</span><span class="nb-meta">Done</span></li>
                        <li><span class="nb-check"></span><span class="nb-text">Linked list assignment</span><span class="nb-meta nb-hot">Tomorrow</span></li>
                        <li><span class="nb-check"></span><span class="nb-text">ER diagram submission</span><span class="nb-meta">Thursday</span></li>
                        <li><span class="nb-check"></span><span class="nb-text">Numerical Analysis midterm</span><span class="nb-meta">Sunday</span></li>
                    </ul>
                    <div class="notebook-foot">
                        <div class="d-flex justify-content-between small mb-1"><span>Study goal</span><span>6 of 10 hours</span></div>
                        <div class="progress progress-ff"><div class="progress-bar" style="width: 60%"></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container pb-5">
    <div class="row g-4">
        <div class="col-md-4">
            <h2 class="h5">Every deadline in one list</h2>
            <p class="text-muted mb-0">Add assignments and exams to their course, set a priority, and filter by what's pending, overdue or due this week.</p>
        </div>
        <div class="col-md-4">
            <h2 class="h5">A planner that won't double-book you</h2>
            <p class="text-muted mb-0">Schedule study sessions and FocusFlow refuses any that overlap, so your plan is always one you can keep.</p>
        </div>
        <div class="col-md-4">
            <h2 class="h5">Goals that track themselves</h2>
            <p class="text-muted mb-0">Set "10 hours this week" and watch the bar fill as you log sessions. No manual updates.</p>
        </div>
    </div>
</section>
