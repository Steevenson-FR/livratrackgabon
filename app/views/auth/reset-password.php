<div class="auth-card">
    <h1>Nouveau mot de passe</h1>
    <p class="muted">Choisissez un nouveau mot de passe (min. 4 caractères, au moins une majuscule).</p>

    <?php if ($msg = flash('error')): ?>
        <div class="alert error"><?= e($msg) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= url('/reset-password') ?>">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <label>Nouveau mot de passe
            <input type="password" name="password" required minlength="4" autofocus>
        </label>
        <label>Confirmer le mot de passe
            <input type="password" name="password_confirm" required minlength="4">
        </label>
        <button class="btn primary" type="submit">Enregistrer</button>
    </form>
</div>
