<div class="auth-wrap">
    <div class="panel">
        <div class="panel-body p-4">
            <h1 class="h3 mb-1">Log in</h1>
            <p class="text-muted">Pick up where you left off.</p>

            <?php if (field_error('form')): ?>
                <div class="alert alert-danger" role="alert"><?= e(field_error('form')) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('/login')) ?>" data-validate novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control<?= invalid_class('email') ?>" id="email" name="email"
                           value="<?= e(old('email')) ?>" data-label="Email" autocomplete="email" required autofocus>
                    <div class="invalid-feedback"><?= e(field_error('email')) ?></div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control<?= invalid_class('password') ?>" id="password" name="password"
                           data-label="Password" autocomplete="current-password" required>
                    <div class="invalid-feedback"><?= e(field_error('password')) ?></div>
                </div>
                <button class="btn btn-primary w-100" type="submit">Log in</button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                New to FocusFlow? <a href="<?= e(url('/signup')) ?>">Create an account</a>
            </p>
        </div>
    </div>
</div>
