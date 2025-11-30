<h2 class="mb-4">Résultats de recherche pour "<?= htmlspecialchars($_GET['q'] ?? '') ?>"</h2>

<?php if (empty($results['products']) && empty($results['customers']) && empty($results['orders'])): ?>
  <div class="alert alert-warning">Aucun résultat trouvé.</div>
<?php endif; ?>

<!-- Produits -->
<?php if (!empty($results['products'])): ?>
  <h4>Produits</h4>
  <ul class="list-group mb-3">
    <?php foreach ($results['products'] as $p): ?>
      <li class="list-group-item"><?= htmlspecialchars($p['name']) ?> (SKU: <?= htmlspecialchars($p['sku']) ?>)</li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<!-- Clients -->
<?php if (!empty($results['customers'])): ?>
  <h4>Clients</h4>
  <ul class="list-group mb-3">
    <?php foreach ($results['customers'] as $c): ?>
      <li class="list-group-item"><?= htmlspecialchars($c['full_name']) ?> - <?= htmlspecialchars($c['email']) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<!-- Commandes -->
<?php if (!empty($results['orders'])): ?>
  <h4>Commandes</h4>
  <ul class="list-group mb-3">
    <?php foreach ($results['orders'] as $o): ?>
      <li class="list-group-item">Commande #<?= (int)$o['id'] ?> - Client: <?= htmlspecialchars($o['full_name']) ?> - Statut: <?= htmlspecialchars($o['status']) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
