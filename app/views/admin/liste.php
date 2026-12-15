<section class="section">
  <div class="container">
    <div class="section-heading">
      <h2>Produits</h2>
      <a href="/admin/produits/ajout" class="btn btn-primary">+ Ajouter un produit</a>
    </div>
    <table class="table table-striped" style="margin-top:30px">
      <thead>
        <tr><th>ID</th><th>Photo</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Note</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($produits as $p): ?>
        <tr>
          <td><?= (int) $p['id'] ?></td>
          <td><img src="<?= htmlspecialchars(photo_url($p['photo'])) ?>" alt="" style="height:50px"></td>
          <td><?= htmlspecialchars($p['nom']) ?></td>
          <td><?= htmlspecialchars($p['categorie_nom']) ?></td>
          <td>$<?= number_format($p['prix'], 2) ?></td>
          <td><?= (int) $p['note'] ?>/5</td>
          <td><a href="/admin/produits/<?= (int) $p['id'] ?>/modifier" class="btn btn-sm btn-default">Modifier</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>