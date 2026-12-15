<section class="section">
  <div class="container">
    <div class="section-heading"><h2><?= htmlspecialchars($titreForm ?? 'Ajouter un produit') ?></h2></div>

    <?php if ($erreurs): ?>
      <div class="alert alert-danger" style="margin-top:20px">
        <ul style="margin:0">
          <?php foreach ($erreurs as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($action ?? '/admin/produits/ajout') ?>" enctype="multipart/form-data" style="margin-top:30px">
      <div class="form-group">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($ancien['nom'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Prix</label>
        <input type="number" step="0.01" min="0" name="prix" class="form-control" value="<?= htmlspecialchars($ancien['prix'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($ancien['description'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Note (1 à 5)</label>
        <input type="number" min="1" max="5" name="note" class="form-control" value="<?= htmlspecialchars($ancien['note'] ?? '3') ?>" required>
      </div>
      <div class="form-group">
        <label>Catégorie</label>
        <select name="categorie_id" class="form-control">
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= (int) ($ancien['categorie_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Photo</label>
        <?php if (!empty($photoActuelle)): ?>
            <div><img src="<?= htmlspecialchars(photo_url($photoActuelle)) ?>" alt="" style="height:80px;margin-bottom:10px"></div>
            <small>Laissez vide pour garder la photo actuelle.</small>
        <?php endif; ?>
        <input type="file" name="photo" accept="image/*" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary"><?= htmlspecialchars($bouton ?? 'Enregistrer') ?></button>
      <a href="/admin/produits" class="btn btn-default">Annuler</a>
    </form>
  </div>
</section>