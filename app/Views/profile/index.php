<div class="page-head">
    <div>
        <h1 class="h2 mb-1">Your profile</h1>
        <p class="text-muted mb-0">Member since <?= e(date('j F Y', strtotime($user['created_at']))) ?></p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel h-100"><div class="panel-body p-4">
            <h2 class="h5 mb-3">Account details</h2>
            <form method="post" action="<?= e(url('/profile')) ?>" data-validate novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control<?= invalid_class('name') ?>" id="name" name="name" minlength="2" maxlength="100"
                           value="<?= e(old('name', $user['name'])) ?>" data-label="Name" required>
                    <div class="invalid-feedback"><?= e(field_error('name')) ?></div>
                </div>
                <div class="mb-4">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control<?= invalid_class('email') ?>" id="email" name="email" maxlength="150"
                           value="<?= e(old('email', $user['email'])) ?>" data-label="Email" required>
                    <div class="invalid-feedback"><?= e(field_error('email')) ?></div>
                </div>
                <button class="btn btn-primary" type="submit">Save details</button>
            </form>
        </div></div>
    </div>

    <div class="col-lg-6">
        <div class="panel h-100"><div class="panel-body p-4">
            <h2 class="h5 mb-3">Change password</h2>
            <form method="post" action="<?= e(url('/profile/password')) ?>" data-validate novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="current_password" class="form-label">Current password</label>
                    <input type="password" class="form-control<?= invalid_class('current_password') ?>" id="current_password"
                           name="current_password" data-label="Current password" autocomplete="current-password" required>
                    <div class="invalid-feedback"><?= e(field_error('current_password')) ?></div>
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label">New password</label>
                    <input type="password" class="form-control<?= invalid_class('new_password') ?>" id="new_password" name="new_password"
                           minlength="8" maxlength="72" data-label="New password" data-needs-letter-number
                           autocomplete="new-password" required aria-describedby="newPasswordHelp">
                    <div class="invalid-feedback"><?= e(field_error('new_password')) ?></div>
                    <div class="form-text" id="newPasswordHelp">At least 8 characters, with a letter and a number.</div>
                </div>
                <div class="mb-4">
                    <label for="new_password_confirm" class="form-label">Confirm new password</label>
                    <input type="password" class="form-control<?= invalid_class('new_password_confirm') ?>" id="new_password_confirm"
                           name="new_password_confirm" data-label="Password confirmation" data-match="#new_password"
                           data-match-message="The two passwords do not match." autocomplete="new-password" required>
                    <div class="invalid-feedback"><?= e(field_error('new_password_confirm')) ?></div>
                </div>
                <button class="btn btn-primary" type="submit">Change password</button>
            </form>
        </div></div>
    </div>

    <div class="col-12">
        <div class="panel"><div class="panel-body p-4">
            <h2 class="h5 mb-3">Your data</h2>
            <div class="row g-3 mb-3">
                <div class="col-6 col-md-3"><div class="stat"><div class="stat-label">Courses</div><div class="stat-value"><?= (int) $counts['courses'] ?></div></div></div>
                <div class="col-6 col-md-3"><div class="stat"><div class="stat-label">Tasks</div><div class="stat-value"><?= (int) $counts['tasks'] ?></div></div></div>
                <div class="col-6 col-md-3"><div class="stat"><div class="stat-label">Study sessions</div><div class="stat-value"><?= (int) $counts['sessions'] ?></div></div></div>
                <div class="col-6 col-md-3"><div class="stat"><div class="stat-label">Notes</div><div class="stat-value"><?= (int) $counts['notes'] ?></div></div></div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-secondary" href="<?= e(url('/export/tasks')) ?>"><i class="bi bi-download me-1"></i>Export tasks (CSV)</a>
                <a class="btn btn-outline-secondary" href="<?= e(url('/export/sessions')) ?>"><i class="bi bi-download me-1"></i>Export study sessions (CSV)</a>
            </div>
        </div></div>
    </div>
</div>
