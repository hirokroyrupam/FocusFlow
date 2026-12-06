<?php
if ($pager['total'] === 0) {
    return;
}
$page  = $pager['page'];
$pages = $pager['pages'];
$start = max(1, $page - 2);
$end   = min($pages, $page + 2);
?>
<div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 mt-3">
    <div class="small text-muted">Showing <?= $pager['from'] ?>-<?= $pager['to'] ?> of <?= $pager['total'] ?></div>
    <?php if ($pages > 1): ?>
        <nav aria-label="Pages">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
                    <a class="page-link" href="<?= e(query_url(['page' => $page - 1 > 1 ? $page - 1 : ''])) ?>" aria-label="Previous page">&laquo;</a>
                </li>
                <?php if ($start > 1): ?>
                    <li class="page-item"><a class="page-link" href="<?= e(query_url(['page' => ''])) ?>">1</a></li>
                    <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link">&hellip;</span></li><?php endif; ?>
                <?php endif; ?>
                <?php for ($i = $start; $i <= $end; $i++): ?>
                    <li class="page-item<?= $i === $page ? ' active' : '' ?>">
                        <a class="page-link" href="<?= e(query_url(['page' => $i > 1 ? $i : ''])) ?>"
                           <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <?php if ($end < $pages): ?>
                    <?php if ($end < $pages - 1): ?><li class="page-item disabled"><span class="page-link">&hellip;</span></li><?php endif; ?>
                    <li class="page-item"><a class="page-link" href="<?= e(query_url(['page' => $pages])) ?>"><?= $pages ?></a></li>
                <?php endif; ?>
                <li class="page-item<?= $page >= $pages ? ' disabled' : '' ?>">
                    <a class="page-link" href="<?= e(query_url(['page' => $page + 1])) ?>" aria-label="Next page">&raquo;</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>
