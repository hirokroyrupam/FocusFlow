<div class="auth-wrap">
    <div class="panel">
        <div class="panel-body p-4">
            <h1 class="h3 mb-1">Log in</h1>
            <p class="text-muted">Pick up where you left off.</p>

            <?php if (field_error('form')): ?>
                <div class="alert alert-danger" role="alert"><?= e(field_error('form')) ?></div>
            <?php endif; ?>

            <?php if (\App\Core\Env::get('GOOGLE_CLIENT_ID') !== ''): ?>
                <div id="googleSignInButton" class="mb-3"></div>
                <form id="googleLoginForm" method="post" action="<?= e(url('/auth/google')) ?>" class="d-none">
                    <?= csrf_field() ?>
                    <input type="hidden" name="credential" id="googleCredential">
                </form>
                <div class="auth-divider"><span>or continue with email</span></div>
            <?php else: ?>
                <div class="alert alert-info small" role="status">Google sign-in is not enabled yet. Add your Google OAuth Client ID to GOOGLE_CLIENT_ID in your .env file to show the Google button.</div>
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

<?php if (\App\Core\Env::get('GOOGLE_CLIENT_ID') !== ''): ?>
<script>
(function () {
    const clientId = <?= json_encode(\App\Core\Env::get('GOOGLE_CLIENT_ID')) ?>;
    const button = document.getElementById('googleSignInButton');
    const form = document.getElementById('googleLoginForm');
    const credential = document.getElementById('googleCredential');
    if (!button || !form || !credential) return;

    function renderGoogleButton() {
        if (!window.google || !google.accounts || !google.accounts.id || button.dataset.initialized === 'true') return;
        google.accounts.id.initialize({
            client_id: clientId,
            callback: function (response) {
                credential.value = response.credential;
                form.submit();
            }
        });
        google.accounts.id.renderButton(button, {
            theme: 'outline', size: 'large', shape: 'rectangular', text: 'signin_with',
            width: Math.min(360, button.clientWidth || 360)
        });
        button.dataset.initialized = 'true';
    }

    const script = document.createElement('script');
    script.src = 'https://accounts.google.com/gsi/client';
    script.async = true;
    script.defer = true;
    script.onload = renderGoogleButton;
    document.head.appendChild(script);
})();
</script>
<?php endif; ?>
