<a href="/produit/<?= $carte['id'] ?>" class="carte carte-<?= $variante ?>">
    <img src="/<?= h($carte['photo']) ?>" alt="<?= h($carte['nom']) ?>">
    <span class="carte-info">
        <span class="carte-nom"><?= h($carte['nom']) ?></span>
        <span class="carte-prix"><?= prix($carte['prix']) ?></span>
    </span>
</a>
