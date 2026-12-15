<section class="section" id="product">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <img src="/assets/images/<?= htmlspecialchars($produit['photo']) ?>"
             alt="<?= htmlspecialchars($produit['nom']) ?>" class="img-fluid">
      </div>
      <div class="col-lg-6">
        <div class="right-content">
          <h4><?= htmlspecialchars($produit['nom']) ?></h4>
          <span class="price">$<?= number_format($produit['prix'], 2) ?></span>
          <ul class="stars">
            <?php for ($i = 0; $i < (int) $produit['note']; $i++): ?>
              <li><i class="fa fa-star"></i></li>
            <?php endfor; ?>
          </ul>
          <p><?= nl2br(htmlspecialchars($produit['description'] ?? '')) ?></p>
          <div class="total">
            <a href="/categorie/<?= (int) $produit['categorie_id'] ?>">
              ← Retour à <?= htmlspecialchars($produit['categorie_nom']) ?>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>