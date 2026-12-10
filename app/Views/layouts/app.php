<?php
use App\Core\Auth;
use App\Core\Flash;

$reminderCount = $reminderCount ?? 0;
$scripts       = $scripts ?? [];
$fullWidth     = $fullWidth ?? false;
$navLinks = [
    '/dashboard' => ['Dashboard', 'bi-speedometer2'],
    '/tasks'     => ['Tasks', 'bi-check2-square'],
    '/sessions'  => ['Study planner', 'bi-calendar-week'],
    '/courses'   => ['Courses', 'bi-journal-bookmark'],
    '/notes'     => ['Notes', 'bi-sticky'],
    '/goals'     => ['Goals', 'bi-bullseye'],
];
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'FocusFlow') ?> | FocusFlow</title>
    <meta name="base-url" content="<?= e(base_path()) ?>">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <script>
    (function () {
        var theme = localStorage.getItem('focusflow-theme') === 'dark' ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', theme);
        document.documentElement.setAttribute('data-bs-theme', theme);
        document.documentElement.style.colorScheme = theme;
    })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body>
<a class="visually-hidden-focusable skip-link" href="#main">Skip to content</a>

<nav class="navbar navbar-expand-lg navbar-ff" aria-label="Main">
    <div class="container">
        <a class="navbar-brand brand" href="<?= e(url(Auth::check() ? '/dashboard' : '/')) ?>">
            <span class="brand-mark"><i class="bi bi-check2"></i></span>FocusFlow
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <?php if (Auth::check()): ?>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php foreach ($navLinks as $path => [$label, $icon]): ?>
                        <li class="nav-item">
                            <a class="nav-link<?= is_active($path) ? ' active' : '' ?>" href="<?= e(url($path)) ?>"
                               <?= is_active($path) ? 'aria-current="page"' : '' ?>>
                                <i class="bi <?= e($icon) ?> me-1"></i><?= e($label) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-nav" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme"><i class="bi bi-moon-stars" data-theme-icon></i></button>
                    <a class="btn btn-nav position-relative" href="<?= e(url('/dashboard#reminders')) ?>"
                       aria-label="Reminders: <?= (int) $reminderCount ?> due soon or overdue">
                        <i class="bi bi-bell"></i>
                        <?php if ($reminderCount > 0): ?>
                            <span class="reminder-badge"><?= (int) $reminderCount ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-nav dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i><?= e(Auth::name()) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= e(url('/profile')) ?>"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="<?= e(url('/export/tasks')) ?>"><i class="bi bi-download me-2"></i>Export tasks (CSV)</a></li>
                            <li><a class="dropdown-item" href="<?= e(url('/export/sessions')) ?>"><i class="bi bi-download me-2"></i>Export sessions (CSV)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="<?= e(url('/logout')) ?>">
                                    <?= csrf_field() ?>
                                    <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Log out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            <?php else: ?>
                <ul class="navbar-nav me-auto"></ul>
                <div class="d-flex gap-2">
                    <button class="btn btn-nav" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme"><i class="bi bi-moon-stars" data-theme-icon></i></button>
                    <a class="btn btn-nav" href="<?= e(url('/login')) ?>">Log in</a>
                    <a class="btn btn-primary btn-sm" href="<?= e(url('/signup')) ?>">Sign up free</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main id="main" class="<?= $fullWidth ? '' : 'container py-4' ?>">
    <?php if ($flashMessages = Flash::messages()): ?>
        <div class="<?= $fullWidth ? 'container pt-3' : '' ?>">
            <?php foreach ($flashMessages as $m): ?>
                <div class="alert alert-<?= e($m['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($m['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>FocusFlow, a personal study planner</span>
        <span>Built with PHP, MySQL and Bootstrap</span>
    </div>
</footer>


<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="confirmTitle">Are you sure?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="confirmBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmOk">Delete</button>
            </div>
        </div>
    </div>
</div>


<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastArea" aria-live="polite"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?php foreach ($scripts as $src): ?>
    <script src="<?= e($src) ?>"></script>
<?php endforeach; ?>
</body>
</html>
