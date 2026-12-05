<div class="auth-wrap">
    <div class="panel">
        <div class="panel-body p-4">
            <h1 class="h3 mb-1">Create your account</h1>
            <p class="text-muted">Your courses, tasks and notes stay private to you.</p>

            <form method="post" action="<?= e(url('/signup')) ?>" data-validate novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control<?= invalid_class('name') ?>" id="name" name="name"
                           value="<?= e(old('name')) ?>" data-label="Name" minlength="2" maxlength="100"
                           autocomplete="name" required autofocus>
                    <div class="invalid-feedback"><?= e(field_error('name')) ?></div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control<?= invalid_class('email') ?>" id="email" name="email"
                           value="<?= e(old('email')) ?>" data-label="Email" maxlength="150" autocomplete="email" required>
                    <div class="invalid-feedback"><?= e(field_error('email')) ?></div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control<?= invalid_class('password') ?>" id="password" name="password"
                           data-label="Password" minlength="8" maxlength="72" data-needs-letter-number
                           autocomplete="new-password" required aria-describedby="passwordHelp">
                    <div class="invalid-feedback"><?= e(field_error('password')) ?></div>
                    <div class="form-text" id="passwordHelp">At least 8 characters, with a letter and a number.</div>
                </div>
                <div class="mb-4">
                    <label for="password_confirm" class="form-label">Confirm password</label>
                    <input type="password" class="form-control<?= invalid_class('password_confirm') ?>" id="password_confirm"
                           name="password_confirm" data-label="Password confirmation" data-match="#password"
                           data-match-message="The two passwords do not match." autocomplete="new-password" required>
                    <div class="invalid-feedback"><?= e(field_error('password_confirm')) ?></div>
                </div>
                <button class="btn btn-primary w-100" type="submit">Create account</button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Already have an account? <a href="<?= e(url('/login')) ?>">Log in</a>
            </p>
        </div>
    </div>
</div>
