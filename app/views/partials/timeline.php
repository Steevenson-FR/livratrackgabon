<ol class="timeline" id="timeline">
    <?php foreach ($etapes as $etape): ?>
        <li>
            <span class="dot"></span>
            <div>
                <strong><?= e(status_label($etape['statut'])) ?></strong>
                <p><?= e($etape['localisation']) ?> - <?= e($etape['date']) ?></p>
                <?php if (!empty($etape['commentaire'])): ?>
                    <small><?= e($etape['commentaire']) ?></small>
                <?php endif; ?>
            </div>
        </li>
    <?php endforeach; ?>
</ol>
