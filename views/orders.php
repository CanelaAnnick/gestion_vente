<h2 class="mb-4">Gestion des commandes</h2>
<form method="post" action="index.php?view=orders&action=store" class="row g-3 mb-4">
  <div class="col-md-6">
    <select name="customer_id" class="form-control" required>
      <option value="">-- Sélectionner un client --</option>
      <?php foreach ($customers as $c): ?>
        <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['full_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <select name="status" class="form-control">
      <option value="NEW">NOUVELLE</option>
      <option value="PAID">PAYÉE</option>
      <option value="CANCELLED">ANNULÉE</option>
    </select>
  </div>
  <div class="col-md-3"><button type="submit" class="btn btn-success w-100">Créer la commande</button></div>
</form>
<table class="table table-hover table-bordered">
  <thead class="table-dark"><tr><th>ID</th><th>Client</th><th>Statut</th><th>Date</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($orders as $o): ?>
      <tr>
        <td><?= (int)$o['id'] ?></td>
        <td><?= htmlspecialchars($o['full_name']) ?></td>
        <td><span class="badge bg-<?= $o['status'] === 'PAID' ? 'success' : ($o['status'] === 'CANCELLED' ? 'danger' : 'secondary') ?>"><?= $o['status'] ?></span></td>
        <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
        <td>
          <form method="post" action="index.php?view=orders&action=delete" class="d-inline">
            <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

