<section class="welcome">
    <div class="welcome-copy">
        <p class="eyebrow">LivraTrack Gabon</p>
        <h1>Suivi professionnel des livraisons</h1>
        <p class="muted">Clients, livreurs et responsable logistique suivent chaque colis depuis l'enregistrement jusqu'a la livraison.</p>
        <a class="btn primary" href="<?= url('/login') ?>">Se connecter</a>
    </div>
    <div class="choice-grid">
        <article class="choice-card">
            <span class="choice-icon">C</span>
            <h2>Compte client</h2>
            <p>Recevoir un acces personnel pour consulter ses colis et suivre les etapes en temps reel.</p>
            <a class="btn" href="<?= url('/register/client') ?>">Creer un compte client</a>
        </article>
        <article class="choice-card">
            <span class="choice-icon accent">L</span>
            <h2>Compte livreur</h2>
            <p>Rejoindre l'equipe terrain, recevoir des livraisons affectees et mettre a jour les statuts.</p>
            <a class="btn" href="<?= url('/register/livreur') ?>">Creer un compte livreur</a>
        </article>
    </div>
</section>
