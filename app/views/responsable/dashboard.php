<section class="stats-grid">
    <article class="stat"><span>Total</span><strong><?= (int) $stats['total'] ?></strong></article>
    <article class="stat"><span>En cours</span><strong><?= (int) $stats['enCours'] ?></strong></article>
    <article class="stat"><span>Livrees</span><strong><?= (int) $stats['livrees'] ?></strong></article>
    <article class="stat warning"><span>Retards</span><strong><?= (int) $stats['retards'] ?></strong></article>
</section>

<!-- Graphiques Chart.js -->
<section class="charts-grid">
    <div class="chart-card">
        <h3>Livraisons par statut</h3>
        <canvas id="chartStatut" height="220"></canvas>
    </div>
    <div class="chart-card">
        <h3>Livraisons par zone</h3>
        <canvas id="chartZone" height="220"></canvas>
    </div>
    <div class="chart-card chart-card--wide">
        <h3>Evolution sur 7 jours</h3>
        <canvas id="chartDays" height="120"></canvas>
    </div>
</section>

<?php if (!empty($retards)): ?>
    <section class="panel alert-panel">
        <div class="panel-head">
            <div>
                <h2>Alertes de retard</h2>
                <p class="muted">Livraisons non terminees dont la date prevue est depassee.</p>
            </div>
            <span class="badge late"><?= count($retards) ?> retard(s)</span>
        </div>
        <?php $livraisons = $retards; require __DIR__ . '/../partials/livraisons-table.php'; ?>
    </section>
<?php endif; ?>

<section class="panel">
    <div class="panel-head">
        <div>
            <h2>Livraisons recentes</h2>
            <p class="muted">Vue rapide des operations en cours.</p>
        </div>
        <a class="btn" href="<?= url('/responsable/livraisons') ?>">Gerer</a>
    </div>
    <?php require __DIR__ . '/../partials/livraisons-table.php'; ?>
</section>

<script>
(function () {
    const COLORS = {
        enregistree:    '#6c757d',
        prise_en_charge:'#0d6efd',
        en_transit:     '#fd7e14',
        arrivee_zone:   '#0dcaf0',
        livree:         '#198754',
        annulee:        '#dc3545',
    };

    // --- Donut : statuts ---
    const statusData = <?= $chartStatus ?>;
    const statusColors = statusData.labels.map(l => COLORS[l] ?? '#adb5bd');
    new Chart(document.getElementById('chartStatut'), {
        type: 'doughnut',
        data: {
            labels: statusData.labels,
            datasets: [{
                data: statusData.data,
                backgroundColor: statusColors,
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // --- Barres : zones ---
    const zoneData = <?= $chartZone ?>;
    new Chart(document.getElementById('chartZone'), {
        type: 'bar',
        data: {
            labels: zoneData.labels,
            datasets: [{
                label: 'Livraisons',
                data: zoneData.data,
                backgroundColor: '#0d6efd',
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    // --- Courbe : 7 derniers jours ---
    const daysData = <?= $chartDays ?>;
    new Chart(document.getElementById('chartDays'), {
        type: 'line',
        data: {
            labels: daysData.labels,
            datasets: [{
                label: 'Livraisons enregistrees',
                data: daysData.data,
                borderColor: '#198754',
                backgroundColor: 'rgba(25,135,84,0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
})();
</script>
