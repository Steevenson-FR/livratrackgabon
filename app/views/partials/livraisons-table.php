<?php if (empty($livraisons)): ?>
    <div class="empty">Aucune livraison trouvee.</div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Numero</th>
                    <th>Client</th>
                    <th>Livreur</th>
                    <th>Statut</th>
                    <th>Envoi</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livraisons as $livraison): ?>
                    <tr>
                        <td><strong><?= e($livraison['numero_suivi']) ?></strong></td>
                        <td><?= e($livraison['client_nom']) ?></td>
                        <td><?= e($livraison['livreur_nom']) ?></td>
                        <td>
                            <span class="badge <?= e($livraison['statut']) ?>"><?= e(status_label($livraison['statut'])) ?></span>
                            <?php if (is_late($livraison)): ?><span class="badge late">Retard</span><?php endif; ?>
                        </td>
                        <td>
                            <?= e($livraison['date_envoi']) ?>
                            <?php if (!empty($livraison['date_livraison'])): ?><small>Prev. <?= e($livraison['date_livraison']) ?></small><?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $role = App\Core\Auth::user()['role'] ?? '';
                            $base = $role === 'livreur' ? '/livreur/livraisons/' : ($role === 'client' ? '/client/livraisons/' : '/responsable/livraisons/');
                            ?>
                            <a class="link" href="<?= url($base . $livraison['id']) ?>">Voir</a>
                            <?php if ($role === 'responsable'): ?>
                                <a class="link" href="<?= url('/responsable/livraisons/' . $livraison['id'] . '/edit') ?>">Modifier</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
