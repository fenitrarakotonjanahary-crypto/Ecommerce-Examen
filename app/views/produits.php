<section class="conteneur liste-entete">
    <div class="fil">
        <a href="/">Accueil</a> &nbsp;/&nbsp;
        <?php if ($active): ?>
            <a href="/produits">Produits</a> &nbsp;/&nbsp; <span><?= h($active['nom']) ?></span>
        <?php else: ?>
            <span>Produits</span>
        <?php endif; ?>
    </div>
    <div class="section-entete">
        <?php if ($active): ?>
            <h1 class="titre-page">Collection <em><?= h($active['nom']) ?>.</em></h1>
            <p class="section-texte"><?= h($active['description']) ?></p>
        <?php else: ?>
            <h1 class="titre-page">Tous nos <em>produits.</em></h1>
            <p class="section-texte">Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p>
        <?php endif; ?>
    </div>
    <div class="onglets">
        <a href="/produits" class="<?= $active ? '' : 'actif' ?>">Tout</a>
        <?php foreach ($categories as $categorie): ?>
            <a href="/categorie/<?= $categorie['id'] ?>" class="<?= $active && $active['id'] == $categorie['id'] ? 'actif' : '' ?>"><?= h($categorie['nom']) ?></a>
        <?php endforeach; ?>
    </div>
</section>

<section class="conteneur liste-corps">
    <?php if (!$produits): ?>
        <p class="vide">Aucun produit pour le moment.</p>
    <?php else: ?>
        <div class="grille-produits">
            <?php foreach ($produits as $carte): ?>
                <?php $variante = 'liste'; include __DIR__ . '/partials/carte.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
