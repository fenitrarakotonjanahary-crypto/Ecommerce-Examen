<div class="annonce">Livraison offerte dès 100 $ · Nouvelle collection de printemps</div>

<header class="entete conteneur">
    <a href="/" class="logo">Hexashop</a>
    <nav class="menu">
        <a href="/" class="<?= $menu === 'accueil' ? 'actif' : '' ?>">Accueil</a>
        <?php foreach ($categories as $categorie): ?>
            <a href="/categorie/<?= $categorie['id'] ?>" class="<?= $menu === 'cat-' . $categorie['id'] ? 'actif' : '' ?>"><?= h($categorie['nom']) ?></a>
        <?php endforeach; ?>
        <a href="/produits" class="<?= $menu === 'produits' ? 'actif' : '' ?>">Produits</a>
        <a href="#contact">À propos</a>
        <a href="#contact">Contact</a>
    </nav>
    <a href="#" class="bouton-panier">Panier (0)</a>
</header>
