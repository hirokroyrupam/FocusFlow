<div class="text-center py-5 mx-auto" style="max-width: 32rem;">
    <div class="display-1 fw-bold error-code">Oops</div>
    <h1 class="h3 mb-3">Something went wrong</h1>
    <p class="text-muted mb-4">Your work is safe. Please try again in a moment.</p>
    <?php if (!empty($detail)): ?>
        <div class="alert alert-warning text-start small"><strong>Debug info</strong> (hidden when APP_DEBUG=false):<br><?= e($detail) ?></div>
    <?php endif; ?>
    <a class="btn btn-primary" href="<?= e(url('/')) ?>">Back to home</a>
</div>
