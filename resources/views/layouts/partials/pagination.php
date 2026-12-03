<?php
/** @var \App\Core\Paginator $paginator */
/** @var array $queryParams */
$window = 2;
$startPage = max(1, $paginator->currentPage - $window);
$endPage = min($paginator->totalPages, $paginator->currentPage + $window);
?>
<div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-600">
    <div>
        Menampilkan <span class="font-semibold text-slate-900"><?= $paginator->firstItem() ?></span>
        &ndash; <span class="font-semibold text-slate-900"><?= $paginator->lastItem() ?></span>
        dari <span class="font-semibold text-slate-900"><?= number_format($paginator->totalItems, 0, ',', '.') ?></span> data
    </div>

    <?php if ($paginator->hasPages()): ?>
        <nav class="inline-flex items-center gap-1" aria-label="Pagination">
            <?php if ($paginator->currentPage > 1): ?>
                <a href="<?= $paginator->url($paginator->currentPage - 1, $queryParams) ?>"
                    class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 transition">
                    &laquo; Prev
                </a>
            <?php else: ?>
                <span class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed">
                    &laquo; Prev
                </span>
            <?php endif; ?>

            <?php if ($startPage > 1): ?>
                <a href="<?= $paginator->url(1, $queryParams) ?>" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100">1</a>
                <?php if ($startPage > 2): ?>
                    <span class="px-1.5 text-slate-400">...</span>
                <?php endif; ?>
            <?php endif; ?>

            <?php for ($p = $startPage; $p <= $endPage; $p++): ?>
                <?php if ($p === $paginator->currentPage): ?>
                    <span class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-semibold"><?= $p ?></span>
                <?php else: ?>
                    <a href="<?= $paginator->url($p, $queryParams) ?>" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 transition">
                        <?= $p ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($endPage < $paginator->totalPages): ?>
                <?php if ($endPage < $paginator->totalPages - 1): ?>
                    <span class="px-1.5 text-slate-400">...</span>
                <?php endif; ?>
                <a href="<?= $paginator->url($paginator->totalPages, $queryParams) ?>" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100">
                    <?= $paginator->totalPages ?>
                </a>
            <?php endif; ?>

            <?php if ($paginator->currentPage < $paginator->totalPages): ?>
                <a href="<?= $paginator->url($paginator->currentPage + 1, $queryParams) ?>"
                    class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 transition">
                    Next &raquo;
                </a>
            <?php else: ?>
                <span class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed">
                    Next &raquo;
                </span>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</div>  