<h2 class="mb-4">Gestion des clients</h2>
<form method="post" action="index.php?view=customers&action=store" class="row g-3 mb-4">
  <div class="col-md-4"><input type="text" name="full_name" class="form-control" placeholder="Nom complet" required></div>
  <div class="col-md-4"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
  <div class="col-md-4"><input type="text" name="phone" class="form-control" placeholder="Téléphone" required></div>
  <div class="col-md-12"><button type="submit" class="btn btn-primary w-100">Ajouter le client</button></div>
</form>
<table class="table table-hover table-bordered">
  <thead class="table-dark"><tr><th>ID</th><th>Nom</th><th>Email</th><th>Téléphone</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($customers as $c): ?>
      <tr>
        <td><?= (int)$c['id'] ?></td>
        <td><?= htmlspecialchars($c['full_name']) ?></td>
        <td><?= htmlspecialchars($c['email']) ?></td>
        <td><?= htmlspecialchars($c['phone']) ?></td>
        <td>
          <form method="post" action="index.php?view=customers&action=delete" class="d-inline">
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
