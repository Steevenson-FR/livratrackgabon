<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Export Livraisons - LivraTrack</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; padding: 24px; }

        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; border-bottom: 2px solid #0f766e; padding-bottom: 12px; }
        .header h1 { font-size: 20px; color: #0f766e; }
        .header .meta { text-align: right; color: #64748b; font-size: 11px; line-height: 1.6; }

        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background: #0f766e; color: #fff; padding: 8px 10px; text-align: left; font-size: 11px; }
        td { padding: 7px 10px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        tr:nth-child(even) td { background: #f8fafc; }

        .badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 10px; font-weight: 700; }
        .badge-livree         { background:#dcfce7; color:#15803d; }
        .badge-en_transit     { background:#fff7ed; color:#c2410c; }
        .badge-prise_en_charge{ background:#dbeafe; color:#1d4ed8; }
        .badge-enregistree    { background:#f1f5f9; color:#475569; }
        .badge-arrivee_zone   { background:#cffafe; color:#0e7490; }
        .badge-annulee        { background:#fee2e2; color:#b91c1c; }

        .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #94a3b8; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 10px; }
        }
    </style>
</head>
<body>

<div class="header">
    <div>
        <h1>LivraTrack — Gabon</h1>
        <p style="color:#64748b;font-size:11px;margin-top:4px;">Rapport des livraisons</p>
    </div>
    <div class="meta">
        <strong>Genere le :</strong> <?= htmlspecialchars($generated) ?><br>
        <strong>Total :</strong> <?= count($livraisons) ?> livraison(s)
        <?php if ($filters['statut']): ?>
            <br><strong>Statut :</strong> <?= htmlspecialchars($filters['statut']) ?>
        <?php endif; ?>
        <?php if ($filters['zone']): ?>
            <br><strong>Zone :</strong> <?= htmlspecialchars($filters['zone']) ?>
        <?php endif; ?>
        <?php if ($filters['date_from'] || $filters['date_to']): ?>
            <br><strong>Periode :</strong> <?= htmlspecialchars($filters['date_from']) ?> → <?= htmlspecialchars($filters['date_to']) ?>
        <?php endif; ?>
    </div>
</div>

<div class="no-print" style="margin-bottom:16px;">
    <button onclick="window.print()" style="background:#0f766e;color:#fff;border:none;padding:8px 18px;border-radius:6px;cursor:pointer;font-size:13px;">
        Imprimer / Enregistrer en PDF
    </button>
    <button onclick="window.close()" style="margin-left:8px;background:#e2e8f0;color:#1e293b;border:none;padding:8px 18px;border-radius:6px;cursor:pointer;font-size:13px;">
        Fermer
    </button>
</div>

<?php if (empty($livraisons)): ?>
    <p style="text-align:center;padding:40px;color:#64748b;">Aucune livraison trouvee pour ces criteres.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>N° Suivi</th>
            <th>Client</th>
            <th>Livreur</th>
            <th>Zone</th>
            <th>Date Envoi</th>
            <th>Date Prevue</th>
            <th>Statut</th>
            <th>Description Colis</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($livraisons as $l): ?>
        <tr>
            <td><strong><?= htmlspecialchars($l['numero_suivi']) ?></strong></td>
            <td><?= htmlspecialchars($l['client_nom'] ?? '-') ?></td>
            <td><?= htmlspecialchars($l['livreur_nom'] ?? '-') ?></td>
            <td><?= htmlspecialchars($l['zone'] ?? '-') ?></td>
            <td><?= htmlspecialchars($l['date_envoi']) ?></td>
            <td><?= htmlspecialchars($l['date_livraison'] ?? '-') ?></td>
            <td>
                <span class="badge badge-<?= htmlspecialchars($l['statut']) ?>">
                    <?= htmlspecialchars(str_replace('_', ' ', $l['statut'])) ?>
                </span>
            </td>
            <td><?= htmlspecialchars(mb_strimwidth($l['colis_desc'], 0, 60, '...')) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<div class="footer">
    LivraTrack — Systeme de suivi des livraisons | Gabon <?= date('Y') ?>
</div>

<script>
    // Auto-print si parametre ?print=1
    const params = new URLSearchParams(window.location.search);
    if (params.get('autoprint') === '1') {
        window.onload = () => window.print();
    }
</script>
</body>
</html>
