<section class="conteneur fiche">
    <div class="fil">
        <a href="/">Accueil</a> &nbsp;/&nbsp; <a href="/produits">Produits</a> &nbsp;/&nbsp; <span><?= h($produit['nom']) ?></span>
    </div>

    <div class="fiche-grille">
        <div class="fiche-photos">
            <img src="/<?= h($produit['photo']) ?>" alt="<?= h($produit['nom']) ?>" class="fiche-photo">
        </div>

        <div class="fiche-infos">
            <a href="/categorie/<?= $produit['categorie_id'] ?>" class="surtitre"><?= h($produit['categorie_nom']) ?></a>
            <h1 class="fiche-titre"><?= h($produit['nom']) ?></h1>
            <span class="fiche-prix"><?= prix($produit['prix']) ?></span>
            <p class="fiche-description"><?= h($produit['description']) ?></p>

            <div class="fiche-achat">
                <div class="quantite">
                    <span>Quantité</span>
                    <div class="quantite-boutons">
                        <button type="button" id="dec" aria-label="Diminuer la quantité">−</button>
                        <span id="qty">1</span>
                        <button type="button" id="inc" aria-label="Augmenter la quantité">+</button>
                    </div>
                </div>
                <div class="total"><span>Total</span><b id="total"><?= prix($produit['prix']) ?></b></div>
                <button type="button" class="bouton-ajout">Ajouter au panier</button>
            </div>
        </div>
    </div>
</section>

<section class="conteneur similaires">
    <div class="similaires-entete">
        <h2 class="titre-similaires">Vous aimerez <em>aussi.</em></h2>
        <a href="/produits" class="lien-souligne lien-petit">Tous les produits</a>
    </div>
    <div class="grille-similaires">
        <?php foreach ($autres as $carte): ?>
            <?php $variante = 'similaire'; include __DIR__ . '/partials/carte.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<script>
    var q = 1, price = <?= (float) $produit['prix'] ?>;
    var qty = document.getElementById('qty');
    var total = document.getElementById('total');

    function maj() {
        qty.textContent = q;
        total.textContent = '$' + (price * q).toFixed(2);
    }

    document.getElementById('dec').addEventListener('click', function () {
        q = Math.max(1, q - 1);
        maj();
    });
    document.getElementById('inc').addEventListener('click', function () {
        q = Math.min(99, q + 1);
        maj();
    });
</script>
