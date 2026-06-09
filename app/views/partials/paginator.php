<?php
/**
 * Variables attendues :
 *   $paginator  = ['page' => N, 'pages' => N, 'total' => N, 'per_page' => N]
 *   $filters    = tableau des filtres GET courants (sans 'page')
 *   $baseUrl    = URL de base (ex: '/responsable/livraisons')
 */
if (($paginator['pages'] ?? 1) <= 1) return;

$page    = (int) $paginator['page'];
$pages   = (int) $paginator['pages'];
$total   = (int) $paginator['total'];

$qs = function(int $p) use ($filters, $baseUrl): string {
    $params = array_filter(array_merge($filters, ['page' => $p]), fn($v) => $v !== '' && $v !== null);
    return $baseUrl . '?' . http_build_query($params);
};
?>
<nav class="paginator" aria-label="Pagination">
    <span class="paginator-info"><?= $total ?> résultat(s) — page <?= $page ?> / <?= $pages ?></span>
    <div class="paginator-links">
        <?php if ($page > 1): ?>
            <a class="btn" href="<?= e($qs(1)) ?>">&laquo;</a>
            <a class="btn" href="<?= e($qs($page - 1)) ?>">&lsaquo; Préc.</a>
        <?php endif; ?>
        <?php
        $start = max(1, $page - 2);
        $end   = min($pages, $page + 2);
        for ($i = $start; $i <= $end; $i++):
        ?>
            <a class="btn <?= $i === $page ? 'primary' : '' ?>" href="<?= e($qs($i)) ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($page < $pages): ?>
            <a class="btn" href="<?= e($qs($page + 1)) ?>">Suiv. &rsaquo;</a>
            <a class="btn" href="<?= e($qs($pages)) ?>">&raquo;</a>
        <?php endif; ?>
    </div>
</nav>
