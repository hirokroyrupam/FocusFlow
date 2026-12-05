<div class="text-center py-5 mx-auto" style="max-width: 32rem;">
    <div class="display-1 fw-bold error-code">404</div>
    <h1 class="h3 mb-3">We can't find that page</h1>
    <p class="text-muted mb-4">The address may be mistyped, or the item was deleted. Head back and pick up where you left off.</p>
    <a class="btn btn-primary" href="<?= e(url(\App\Core\Auth::check() ? '/dashboard' : '/')) ?>">
        <?= \App\Core\Auth::check() ? 'Go to dashboard' : 'Go to home page' ?>
    </a>
</div>
