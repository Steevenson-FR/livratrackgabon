<div class="auth-card">
    <h1>Mot de passe oublié</h1>
    <p class="muted">Entrez votre adresse email pour recevoir un lien de réinitialisation.</p>

    <?php if ($msg = flash('success')): ?>
        <div class="alert success"><?= e($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = flash('error')): ?>
        <div class="alert error"><?= e($msg) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= url('/forgot-password') ?>">
        <label>Adresse email
            <input type="email" name="email" required placeholder="votre@email.com" autofocus>
        </label>
        <button class="btn primary" type="submit">Envoyer le lien</button>
    </form>
    <p style="margin-top:16px;font-size:13px;">
        <a href="<?= url('/login') ?>">← Retour à la connexion</a>
    </p>
</div>
