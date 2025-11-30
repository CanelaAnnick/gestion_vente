<h2 class="mb-4">Gestion des produits</h2>
<form method="post" action="index.php?view=products&action=store" class="row g-3 mb-4">
  <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Nom du produit" required></div>
  <div class="col-md-2"><input type="text" name="sku" class="form-control" placeholder="SKU" required></div>
  <div class="col-md-2"><input type="number" name="price" step="0.01" class="form-control" placeholder="Prix (€)" required></div>
  <div class="col-md-2"><input type="number" name="stock" class="form-control" placeholder="Stock" required></div>
  <div class="col-md-3"><button type="submit" class="btn btn-success w-100">Ajouter le produit</button></div>
</form>
<table class="table table-hover table-bordered">
  <thead class="table-dark"><tr><th>ID</th><th>Nom</th><th>SKU</th><th>Prix</th><th>Stock</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($products as $p): ?>
      <tr>
        <td><?= (int)$p['id'] ?></td>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= htmlspecialchars($p['sku']) ?></td>
        <td>Fcfa <?= number_format($p['price'], 2, ',', ' ') ?></td>
        <td><?= (int)$p['stock'] ?></td>
        <td>
          <form method="post" action="index.php?view=products&action=delete" class="d-inline">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
