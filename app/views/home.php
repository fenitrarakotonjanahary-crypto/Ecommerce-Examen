<section class="conteneur hero">
    <div class="hero-texte">
        <span class="surtitre">Boutique en ligne · Mode femme, homme, enfant</span>
        <h1>Les détails font <em>toute la différence.</em></h1>
        <p class="intro">Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
        <div class="actions">
            <a href="/produits" class="bouton">Découvrir la collection</a>
            <a href="#nouveautes" class="lien-souligne lien-grand">Voir les nouveautés</a>
        </div>
    </div>
    <div class="hero-visuel">
        <img src="/assets/images/left-banner-image.jpg" alt="Femme en robe bordeaux avec des sacs de shopping" class="hero-img-principale">
        <img src="/assets/images/baner-right-image-01.jpg" alt="Femme avec lunettes et sac" class="hero-img-ronde">
        <img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé et accessoires" class="hero-img-petite">
        <div class="hero-pastille">Nouvelle collection</div>
    </div>
</section>

<div class="bande">
    <div class="conteneur bande-contenu">
        <?php foreach ($categories as $categorie): ?>
            <a href="/categorie/<?= $categorie['id'] ?>"><?= h($categorie['nom']) ?></a>
        <?php endforeach; ?>
    </div>
</div>

<section class="conteneur section-vignettes">
    <div class="section-entete">
        <h2 class="titre-section">Quatre façons<br>de s'habiller.</h2>
        <p class="section-texte">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
    </div>
    <div class="vignettes">
        <?php foreach ($categories as $i => $categorie): ?>
            <a href="/categorie/<?= $categorie['id'] ?>" class="vignette">
                <img src="/assets/images/<?= h($categorie['image']) ?>" alt="<?= h($categorie['nom']) ?>" class="arche">
                <span class="vignette-legende">
                    <span class="vignette-nom"><?= h($categorie['nom']) ?></span>
                    <span class="vignette-numero"><?= sprintf('%02d', $i + 1) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section id="nouveautes" class="conteneur section-nouveautes">
    <h2 class="titre-section">Les nouveautés</h2>
    <?php foreach ($nouveautes as $bloc): ?>
        <div class="bloc-categorie">
            <div class="bloc-intro">
                <h3><?= h($bloc['categorie']['nom']) ?></h3>
                <p><?= h($bloc['categorie']['description']) ?></p>
                <a href="/categorie/<?= $bloc['categorie']['id'] ?>" class="lien-souligne lien-petit">Tout voir</a>
            </div>
            <?php if (!$bloc['produits']): ?>
                <p class="vide">Aucun produit pour le moment.</p>
            <?php endif; ?>
            <?php foreach ($bloc['produits'] as $carte): ?>
                <?php $variante = 'accueil'; include __DIR__ . '/partials/carte.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</section>

<section class="conteneur section-maroquinerie">
    <div class="maroquinerie">
        <div class="maroquinerie-texte">
            <span class="surtitre surtitre-clair">Maroquinerie</span>
            <h2>Sacs en cuir, <em>nouvelle collection.</em></h2>
            <p>Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.</p>
            <a href="/produits" class="bouton bouton-clair">Découvrir</a>
        </div>
        <div class="maroquinerie-images">
            <img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé noir et accessoires" class="arche">
            <img src="/assets/images/explore-image-02.jpg" alt="Femme en combinaison bleue avec un sac" class="arche">
        </div>
    </div>
</section>

<section class="conteneur lettre">
    <h2>Abonnez-vous et recevez <em>30 % de réduction.</em></h2>
    <p>Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.</p>
    <form class="lettre-form">
        <label for="mail" class="cache">Adresse e-mail</label>
        <input id="mail" type="email" placeholder="votre@email.com">
        <button type="button">Je m'abonne</button>
    </form>
</section>
