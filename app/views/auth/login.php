<section class="login-card">
    <div>
        <p class="eyebrow">LivraTrack Gabon</p>
        <h1>Connexion</h1>
        <p class="muted">Accedez a votre espace responsable, livreur ou client.</p>
    </div>
    <?php if ($message = flash('error')): ?>
        <div class="alert error"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($message = flash('success')): ?>
        <div class="alert success"><?= e($message) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= url('/login') ?>" class="form-grid single">
        <label>
            Nom utilisateur
            <input type="text" name="username" required autofocus>
        </label>
        <label>
            Mot de passe
            <input type="password" name="password" required>
        </label>
        <button class="btn primary" type="submit">Se connecter</button>
    </form>
    <div class="demo-users">
        <strong>Comptes demo</strong>
        <span>responsable / admin123</span>
        <span>livreur1 / admin123</span>
        <span>client1 / admin123</span>
    </div>
    <div class="auth-links">
        <a class="link" href="<?= url('/') ?>">Accueil</a>
        <a class="link" href="<?= url('/forgot-password') ?>">Mot de passe oublié ?</a>
        <a class="link" href="<?= url('/register/client') ?>">Creer un compte client</a>
        <a class="link" href="<?= url('/register/livreur') ?>">Creer un compte livreur</a>
    </div>
</section>
